<?php

declare(strict_types=1);

namespace App\DTOs;

final readonly class WebhookResult
{
    private function __construct(
        public bool $processed,
        public string $eventId,
        public ?string $transactionType,
        public ?string $providerReference,
        public ?string $newStatus,
        public ?string $failureReason,
        public array $metadata,
    ) {}

    public static function processed(
        string $eventId,
        string $transactionType,
        string $providerReference,
        string $newStatus,
        array $metadata = [],
    ): self {
        return new self(
            processed: true,
            eventId: $eventId,
            transactionType: $transactionType,
            providerReference: $providerReference,
            newStatus: $newStatus,
            failureReason: null,
            metadata: $metadata,
        );
    }

    public static function ignored(string $eventId, string $reason): self
    {
        return new self(
            processed: false,
            eventId: $eventId,
            transactionType: null,
            providerReference: null,
            newStatus: null,
            failureReason: $reason,
            metadata: [],
        );
    }

    public static function duplicate(string $eventId): self
    {
        return new self(
            processed: false,
            eventId: $eventId,
            transactionType: null,
            providerReference: null,
            newStatus: null,
            failureReason: 'Duplicate event',
            metadata: [],
        );
    }
}
