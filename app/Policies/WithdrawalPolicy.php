<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\KycTier;
use App\Models\User;
use App\Models\Withdrawal;

class WithdrawalPolicy
{
    public function create(User $user): bool
    {
        if ($user->status === 'banned' || $user->status === 'suspended') {
            return false;
        }

        // KYC must be at least Standard to withdraw
        if (!$user->kycTier()->canWithdraw()) {
            return false;
        }

        $wallet = $user->wallet;
        if ($wallet && $wallet->isLocked()) {
            return false;
        }

        return true;
    }

    public function view(User $user, Withdrawal $withdrawal): bool
    {
        return $user->id === $withdrawal->user_id;
    }
}
