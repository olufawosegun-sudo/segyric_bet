<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\DepositStatus;
use App\Enums\WithdrawalStatus;

/**
 * Immutable result returned by a payment provider after an operation.
 */
final readonly class ProviderResult
{
    private function __construct(
        public bool $success,
        public string $providerReference,
        public ?string $redirectUrl,
        public ?string $status,
        public ?int $feeMinor,
        public ?string $failureReason,
        public array $metadata,
    ) {}

    public static function requiresAction(
        string $providerReference,
        string $redirectUrl,
        array $metadata = [],
    ): self {
        return new self(
            success: false,
            providerReference: $providerReference,
            redirectUrl: $redirectUrl,
            status: 'requires_action',
            feeMinor: null,
            failureReason: null,
            metadata: $metadata,
        );
    }

    public static function processing(
        string $providerReference,
        ?int $feeMinor = null,
        array $metadata = [],
    ): self {
        return new self(
            success: false,
            providerReference: $providerReference,
            redirectUrl: null,
            status: 'processing',
            feeMinor: $feeMinor,
            failureReason: null,
            metadata: $metadata,
        );
    }

    public static function succeeded(
        string $providerReference,
        ?int $feeMinor = null,
        array $metadata = [],
    ): self {
        return new self(
            success: true,
            providerReference: $providerReference,
            redirectUrl: null,
            status: 'succeeded',
            feeMinor: $feeMinor,
            failureReason: null,
            metadata: $metadata,
        );
    }

    public static function failed(
        string $providerReference,
        string $reason,
        array $metadata = [],
    ): self {
        return new self(
            success: false,
            providerReference: $providerReference,
            redirectUrl: null,
            status: 'failed',
            feeMinor: null,
            failureReason: $reason,
            metadata: $metadata,
        );
    }

    public function isRequiresAction(): bool
    {
        return $this->status === 'requires_action';
    }

    public function isProcessing(): bool
    {
        return $this->status === 'processing';
    }
}
