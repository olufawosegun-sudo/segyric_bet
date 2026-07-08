<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\PaymentMethod;
use App\Models\User;

class PaymentMethodPolicy
{
    public function update(User $user, PaymentMethod $method): bool
    {
        return $user->id === $method->user_id;
    }

    public function delete(User $user, PaymentMethod $method): bool
    {
        // Can't delete if method is used in a pending transaction
        $hasPendingDeposit = $user->deposits()
            ->where('payment_method_id', $method->id)
            ->whereIn('status', ['created', 'requires_action', 'processing'])
            ->exists();

        $hasPendingWithdrawal = $user->withdrawals()
            ->where('payment_method_id', $method->id)
            ->whereIn('status', ['created', 'requires_action', 'processing'])
            ->exists();

        if ($hasPendingDeposit || $hasPendingWithdrawal) {
            return false;
        }

        return $user->id === $method->user_id;
    }
}
