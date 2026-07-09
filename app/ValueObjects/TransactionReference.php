<?php

declare(strict_types=1);

namespace App\ValueObjects;

use Illuminate\Support\Str;

/**
 * Generates unique, human-readable transaction references.
 *
 * Format: SEG-{TYPE}-{YYYYMMDD}-{ULID}
 * Examples:
 *   SEG-DEP-20260705-01J3XYZABC...
 *   SEG-WDR-20260705-01J3XYZDEF...
 */
final readonly class TransactionReference
{
    private function __construct(
        public string $value,
    ) {}

    public static function forDeposit(): self
    {
        return new self('SEG-DEP-' . date('Ymd') . '-' . strtoupper((string) Str::ulid()));
    }

    public static function forWithdrawal(): self
    {
        return new self('SEG-WDR-' . date('Ymd') . '-' . strtoupper((string) Str::ulid()));
    }

    public static function forRefund(): self
    {
        return new self('SEG-RFD-' . date('Ymd') . '-' . strtoupper((string) Str::ulid()));
    }

    public static function fromString(string $value): self
    {
        return new self($value);
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
