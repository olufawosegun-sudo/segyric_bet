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
        // Placeholder: integrate with pragmarx/google2fa
        // $google2fa = new \PragmaRX\Google2FA\Google2FA();
        // return $google2fa->verifyKey($user->two_factor_secret, $code);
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
