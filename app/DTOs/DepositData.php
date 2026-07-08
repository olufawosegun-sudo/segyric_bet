<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\PaymentMethodType;
use App\ValueObjects\Money;

final readonly class DepositData
{
    public function __construct(
        public int $userId,
        public int $walletId,
        public Money $amount,
        public PaymentMethodType $methodType,
        public ?int $paymentMethodId,
        public string $idempotencyKey,
        public ?string $promoCode,
        public string $ipAddress,
        public string $userAgent,
    ) {}
}
