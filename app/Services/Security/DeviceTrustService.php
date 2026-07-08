<?php

declare(strict_types=1);

namespace App\Services\Security;

use App\Models\DeviceTrust;
use App\Models\User;

/**
 * Device trust management.
 *
 * Trusts a device for 30 days. Re-verifies on IP/locale change.
 * Fingerprint = hash(User-Agent + IP subnet + Accept-Language).
 */
class DeviceTrustService
{
    private const TRUST_DAYS = 30;

    /**
     * Check if the current request is from a trusted device.
     */
    public function isTrusted(User $user, string $ipAddress, string $userAgent): bool
    {
        $fingerprint = $this->generateFingerprint($ipAddress, $userAgent);

        return DeviceTrust::where('user_id', $user->id)
            ->where('device_fingerprint', $fingerprint)
            ->active()
            ->exists();
    }

    /**
     * Trust the current device for the configured duration.
     */
    public function trustDevice(
        User $user,
        string $ipAddress,
        string $userAgent,
        ?string $location = null,
    ): DeviceTrust {
        $fingerprint = $this->generateFingerprint($ipAddress, $userAgent);

        // Update existing or create new
        return DeviceTrust::updateOrCreate(
            [
                'user_id' => $user->id,
                'device_fingerprint' => $fingerprint,
            ],
            [
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'location' => $location,
                'trusted_until' => now()->addDays(self::TRUST_DAYS),
                'last_used_at' => now(),
                'is_revoked' => false,
            ],
        );
    }

    /**
     * Record usage of a trusted device (extends no trust, just tracks).
     */
    public function recordUsage(User $user, string $ipAddress, string $userAgent): void
    {
        $fingerprint = $this->generateFingerprint($ipAddress, $userAgent);

        DeviceTrust::where('user_id', $user->id)
            ->where('device_fingerprint', $fingerprint)
            ->active()
            ->update(['last_used_at' => now()]);
    }

    /**
     * Revoke trust for all devices of a user.
     */
    public function revokeAll(User $user): void
    {
        DeviceTrust::where('user_id', $user->id)
            ->update(['is_revoked' => true]);
    }

    /**
     * Revoke trust for a specific device.
     */
    public function revoke(int $deviceTrustId): void
    {
        DeviceTrust::where('id', $deviceTrustId)
            ->update(['is_revoked' => true]);
    }

    /**
     * Check if the IP has changed significantly from trusted devices.
     * Returns true if the IP is suspicious (different subnet).
     */
    public function isIpSuspicious(User $user, string $currentIp): bool
    {
        $trustedDevices = DeviceTrust::where('user_id', $user->id)
            ->active()
            ->get();

        if ($trustedDevices->isEmpty()) {
            return false; // No trusted devices = first time, not suspicious
        }

        $currentSubnet = $this->getSubnet($currentIp);

        foreach ($trustedDevices as $device) {
            if ($this->getSubnet($device->ip_address) === $currentSubnet) {
                return false; // Same subnet as a trusted device
            }
        }

        return true; // Different subnet from all trusted devices
    }

    // ─── Private ────────────────────────────────────────────

    private function generateFingerprint(string $ipAddress, string $userAgent): string
    {
        $subnet = $this->getSubnet($ipAddress);
        $acceptLanguage = request()->header('Accept-Language', 'en');

        return hash('sha256', "{$subnet}|{$userAgent}|{$acceptLanguage}");
    }

    /**
     * Get the /24 subnet for IPv4, or /48 for IPv6.
     */
    private function getSubnet(string $ip): string
    {
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            // /48 subnet for IPv6
            $parts = explode(':', $ip);
            return implode(':', array_slice($parts, 0, 3));
        }

        // /24 subnet for IPv4
        $parts = explode('.', $ip);
        return implode('.', array_slice($parts, 0, 3));
    }
}
