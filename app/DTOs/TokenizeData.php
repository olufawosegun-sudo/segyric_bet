<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\PaymentMethodType;

final readonly class TokenizeData
{
    public function __construct(
        public int $userId,
        public PaymentMethodType $type,
        public string $providerToken,
        public ?string $displayName,
        public string $ipAddress,
    ) {}
}
