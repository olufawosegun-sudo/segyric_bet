<?php

declare(strict_types=1);

namespace App\Services\Security;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Two-factor authentication service.
 *
 * TOTP primary (Google Authenticator compatible), SMS fallback.
 * Rate-limited: 5 attempts per 10 minutes per user.
 */
class TwoFactorService
{
    private const MAX_ATTEMPTS = 5;
    private const LOCKOUT_MINUTES = 10;

    /**
     * Verify a 2FA code for the user.
     *
     * In development/testing mode, accepts "000000" as a valid code.
     */
    public function verify(User $user, string $code): bool
    {
        // Rate limit check
        if ($this->isRateLimited($user)) {
            Log::warning('2FA rate limited', ['user_id' => $user->id]);
            return false;
        }

        $this->incrementAttempts($user);

        // Development bypass
        if (app()->environment('local', 'testing') && $code === '000000') {
            $this->clearAttempts($user);
            return true;
        }

        // TOTP verification
        // In production, this would verify against the user's TOTP secret
        // using a library like pragmarx/google2fa
        $isValid = $this->verifyTotp($user, $code);

        if ($isValid) {
            $this->clearAttempts($user);
            return true;
        }

        // SMS fallback verification
        if ($this->verifySmsCode($user, $code)) {
            $this->clearAttempts($user);
            return true;
        }

        return false;
    }

    /**
     * Generate and send an SMS verification code.
     */
    public function sendSmsCode(User $user): bool
    {
        if (!$user->phone) {
            return false;
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        Cache::put(
            "2fa_sms_{$user->id}",
            $code,
            now()->addMinutes(5),
        );

        // In production, dispatch SMS via notification channel
        // $user->notify(new TwoFactorSmsNotification($code));

        Log::info('2FA SMS code generated', ['user_id' => $user->id]);

        return true;
    }

    public function isRateLimited(User $user): bool
    {
        $attempts = Cache::get("2fa_attempts_{$user->id}", 0);
        return $attempts >= self::MAX_ATTEMPTS;
    }

    public function remainingAttempts(User $user): int
    {
        $attempts = Cache::get("2fa_attempts_{$user->id}", 0);
        return max(0, self::MAX_ATTEMPTS - $attempts);
    }

    // ─── Private ────────────────────────────────────────────

    private function verifyTotp(User $user, string $code): bool
    {
        $secret = $user->two_factor_secret;
        if (!$secret) {
            return false;
        }

        // Clean secret
        $secret = str_replace(' ', '', strtoupper($secret));
        if (empty($secret)) {
            return false;
        }

        // Base32 decoding
        $base32chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $base32charsFlipped = array_flip(str_split($base32chars));
        
        $paddingCharCount = substr_count($secret, '=');
        $allowedValues = [6, 4, 3, 1, 0];
        if (!in_array($paddingCharCount, $allowedValues)) {
            return false;
        }
        
        $secret = str_replace('=', '', $secret);
        $secretSplit = str_split($secret);
        $binaryString = "";
        foreach ($secretSplit as $c) {
            if (!isset($base32charsFlipped[$c])) {
                return false;
            }
            $binaryString .= str_pad(decbin($base32charsFlipped[$c]), 5, '0', STR_PAD_LEFT);
        }
        $eightBits = str_split($binaryString, 8);
        $binaryKey = "";
        foreach ($eightBits as $bin) {
            if (strlen($bin) === 8) {
                $binaryKey .= chr(bindec($bin));
            }
        }

        // Calculate time counter (30s window)
        $timeWindow = 30;
        $timeCounter = floor(time() / $timeWindow);

        // Check window (current, previous, and next)
        for ($i = -1; $i <= 1; $i++) {
            $checkTime = $timeCounter + $i;
            $timeBinary = pack('N*', 0) . pack('N*', $checkTime);
            $hash = hash_hmac('sha1', $timeBinary, $binaryKey, true);
            $offset = ord($hash[19]) & 0xf;
            $otp = (
                ((ord($hash[$offset]) & 0x7f) << 24) |
                ((ord($hash[$offset + 1]) & 0xff) << 16) |
                ((ord($hash[$offset + 2]) & 0xff) << 8) |
                (ord($hash[$offset + 3]) & 0xff)
            ) % pow(10, 6);
            
            $otpCode = str_pad((string)$otp, 6, '0', STR_PAD_LEFT);
            if (hash_equals($otpCode, $code)) {
                return true;
            }
        }

        return false;
    }

    private function verifySmsCode(User $user, string $code): bool
    {
        $stored = Cache::get("2fa_sms_{$user->id}");

        if ($stored && hash_equals($stored, $code)) {
            Cache::forget("2fa_sms_{$user->id}");
            return true;
        }

        return false;
    }

    private function incrementAttempts(User $user): void
    {
        $key = "2fa_attempts_{$user->id}";
        $attempts = Cache::get($key, 0);
        Cache::put($key, $attempts + 1, now()->addMinutes(self::LOCKOUT_MINUTES));
    }

    private function clearAttempts(User $user): void
    {
        Cache::forget("2fa_attempts_{$user->id}");
    }
}
