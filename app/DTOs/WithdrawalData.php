<?php

declare(strict_types=1);

namespace App\DTOs;

use App\ValueObjects\Money;

final readonly class WithdrawalData
{
    public function __construct(
        public int $userId,
        public int $walletId,
        public Money $amount,
        public int $paymentMethodId,
        public string $idempotencyKey,
        public string $twoFactorCode,
        public string $ipAddress,
        public string $userAgent,
    ) {}
}
