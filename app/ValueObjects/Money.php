<?php

declare(strict_types=1);

namespace App\ValueObjects;

use Brick\Math\BigInteger;
use Brick\Math\Exception\MathException;
use Brick\Math\RoundingMode;
use InvalidArgumentException;

/**
 * Immutable Money value object.
 *
 * All monetary values are stored as BIGINT minor units (e.g. pence, kobo, cents).
 * Zero float math anywhere in the system.
 */
final readonly class Money
{
    private BigInteger $amount;

    private function __construct(
        BigInteger $amount,
        public string $currency,
    ) {
        $this->amount = $amount;
    }

    // ─── Factories ──────────────────────────────────────────

    public static function fromMinorUnits(int|string $amount, string $currency): self
    {
        return new self(
            BigInteger::of($amount),
            strtoupper($currency),
        );
    }

    public static function zero(string $currency): self
    {
        return new self(BigInteger::zero(), strtoupper($currency));
    }

    // ─── Arithmetic (returns a new instance) ────────────────

    public function add(self $other): self
    {
        $this->assertSameCurrency($other);

        return new self(
            $this->amount->plus($other->amount),
            $this->currency,
        );
    }

    public function subtract(self $other): self
    {
        $this->assertSameCurrency($other);

        return new self(
            $this->amount->minus($other->amount),
            $this->currency,
        );
    }

    // ─── Comparisons ────────────────────────────────────────

    public function isGreaterThan(self $other): bool
    {
        $this->assertSameCurrency($other);
        return $this->amount->isGreaterThan($other->amount);
    }

    public function isGreaterThanOrEqual(self $other): bool
    {
        $this->assertSameCurrency($other);
        return $this->amount->isGreaterThanOrEqualTo($other->amount);
    }

    public function isLessThan(self $other): bool
    {
        $this->assertSameCurrency($other);
        return $this->amount->isLessThan($other->amount);
    }

    public function isZero(): bool
    {
        return $this->amount->isZero();
    }

    public function isPositive(): bool
    {
        return $this->amount->isPositive();
    }

    public function isNegative(): bool
    {
        return $this->amount->isNegative();
    }

    // ─── Accessors ──────────────────────────────────────────

    public function toMinorUnits(): int
    {
        return $this->amount->toInt();
    }

    public function toBigInteger(): BigInteger
    {
        return $this->amount;
    }

    /**
     * Format for display. Uses the currency's minor-unit exponent.
     * e.g. 150000 NGN → "1,500.00", 100 GBP → "1.00"
     */
    public function format(): string
    {
        $exponent = $this->minorUnitExponent();
        $divisor = BigInteger::of(10)->power($exponent);
        $whole = $this->amount->quotient($divisor);
        $fraction = $this->amount->remainder($divisor)->abs();

        $wholeFormatted = number_format((float) $whole->__toString(), 0, '.', ',');
        $fractionFormatted = str_pad($fraction->__toString(), $exponent, '0', STR_PAD_LEFT);

        return $wholeFormatted . '.' . $fractionFormatted;
    }

    /**
     * Format with currency symbol.
     * e.g. "₦1,500.00" or "£1.00"
     */
    public function formatWithSymbol(): string
    {
        return $this->currencySymbol() . $this->format();
    }

    public function currencySymbol(): string
    {
        return match ($this->currency) {
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'NGN' => '₦',
            'GHS' => 'GH₵',
            'KES' => 'KSh',
            'ZAR' => 'R',
            'CAD' => 'C$',
            'AUD' => 'A$',
            'INR' => '₹',
            'JPY' => '¥',
            default => $this->currency . ' ',
        };
    }

    // ─── Internals ──────────────────────────────────────────

    private function minorUnitExponent(): int
    {
        return match ($this->currency) {
            'JPY', 'KRW', 'VND' => 0,
            'BHD', 'KWD', 'OMR' => 3,
            default => 2,
        };
    }

    private function assertSameCurrency(self $other): void
    {
        if ($this->currency !== $other->currency) {
            throw new InvalidArgumentException(
                "Cannot operate on different currencies: {$this->currency} vs {$other->currency}"
            );
        }
    }

    public function __toString(): string
    {
        return $this->formatWithSymbol();
    }
}
