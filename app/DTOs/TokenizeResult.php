<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\PaymentMethodType;

final readonly class TokenizeResult
{
    private function __construct(
        public bool $success,
        public ?string $token,
        public ?string $lastFour,
        public ?string $brand,
        public ?string $bankName,
        public ?string $expiresAt,
        public ?string $failureReason,
        public array $metadata,
    ) {}

    public static function succeeded(
        string $token,
        ?string $lastFour = null,
        ?string $brand = null,
        ?string $bankName = null,
        ?string $expiresAt = null,
        array $metadata = [],
    ): self {
        return new self(
            success: true,
            token: $token,
            lastFour: $lastFour,
            brand: $brand,
            bankName: $bankName,
            expiresAt: $expiresAt,
            failureReason: null,
            metadata: $metadata,
        );
    }

    public static function failed(string $reason): self
    {
        return new self(
            success: false,
            token: null,
            lastFour: null,
            brand: null,
            bankName: null,
            expiresAt: null,
            failureReason: $reason,
            metadata: [],
        );
    }
}
