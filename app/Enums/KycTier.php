<?php

declare(strict_types=1);

namespace App\Enums;

enum KycTier: string
{
    case Unverified = 'unverified';
    case Basic = 'basic';        // Email + phone verified
    case Standard = 'standard';  // ID document verified
    case Enhanced = 'enhanced';  // Proof of address + source of funds

    public function label(): string
    {
        return match ($this) {
            self::Unverified => 'Unverified',
            self::Basic => 'Basic',
            self::Standard => 'Standard',
            self::Enhanced => 'Enhanced',
        };
    }

    /**
     * Numeric level for comparison: higher = more verified.
     */
    public function level(): int
    {
        return match ($this) {
            self::Unverified => 0,
            self::Basic => 1,
            self::Standard => 2,
            self::Enhanced => 3,
        };
    }

    public function meetsRequirement(self $required): bool
    {
        return $this->level() >= $required->level();
    }

    /**
     * Daily deposit limit multiplier based on KYC tier (minor units).
     * Actual limits come from config; this is the tier ceiling.
     */
    public function depositLimitMultiplier(): float
    {
        return match ($this) {
            self::Unverified => 0.1,
            self::Basic => 0.5,
            self::Standard => 1.0,
            self::Enhanced => 2.0,
        };
    }

    /**
     * Whether this tier allows withdrawals.
     */
    public function canWithdraw(): bool
    {
        return $this->level() >= self::Standard->level();
    }
}
