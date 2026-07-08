<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Deposit;
use App\Models\User;

class DepositPolicy
{
    public function create(User $user): bool
    {
        // User must be active
        if ($user->status === 'banned' || $user->status === 'suspended') {
            return false;
        }

        // Wallet must not be locked
        $wallet = $user->wallet;
        if ($wallet && $wallet->isLocked()) {
            return false;
        }

        return true;
    }

    public function view(User $user, Deposit $deposit): bool
    {
        return $user->id === $deposit->user_id;
    }
}
