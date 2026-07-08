<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Models\Wallet;
use App\ValueObjects\Money;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Core wallet operations with pessimistic locking.
 */
class WalletService
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
    ) {}

    /**
     * Get or create a wallet for the user.
     */
    public function getOrCreate(User $user): Wallet
    {
        return Wallet::firstOrCreate(
            ['user_id' => $user->id],
            [
                'balance' => 0,
                'bonus_balance' => 0,
                'currency' => $user->currency ?? 'NGN',
            ],
        );
    }

    /**
     * Credit the wallet (add funds). Uses DB transaction + row lock.
     */
    public function credit(Wallet $wallet, Money $amount, string $reason, ?int $sourceId = null): void
    {
        if (!$amount->isPositive()) {
            throw new RuntimeException('Credit amount must be positive.');
        }

        DB::transaction(function () use ($wallet, $amount, $reason, $sourceId) {
            // Lock the row for update
            $locked = Wallet::where('id', $wallet->id)->lockForUpdate()->first();

            if (!$locked || $locked->isLocked()) {
                throw new RuntimeException('Wallet is locked or unavailable.');
            }

            $locked->balance += $amount->toMinorUnits();
            $locked->save();

            // Refresh the passed wallet instance
            $wallet->refresh();
        });
    }

    /**
     * Debit the wallet (remove funds). Uses DB transaction + row lock.
     * Throws if insufficient balance.
     */
    public function debit(Wallet $wallet, Money $amount, string $reason, ?int $sourceId = null): void
    {
        if (!$amount->isPositive()) {
            throw new RuntimeException('Debit amount must be positive.');
        }

        DB::transaction(function () use ($wallet, $amount, $reason) {
            $locked = Wallet::where('id', $wallet->id)->lockForUpdate()->first();

            if (!$locked || $locked->isLocked()) {
                throw new RuntimeException('Wallet is locked or unavailable.');
            }

            $available = $locked->availableBalanceAsMoney();

            if ($amount->isGreaterThan($available)) {
                throw new RuntimeException(
                    "Insufficient balance. Available: {$available->formatWithSymbol()}, "
                    . "Requested: {$amount->formatWithSymbol()}"
                );
            }

            $locked->balance -= $amount->toMinorUnits();
            $locked->save();

            $wallet->refresh();
        });
    }

    /**
     * Get the available balance (balance minus pending withdrawals).
     */
    public function availableBalance(Wallet $wallet): Money
    {
        return $wallet->availableBalanceAsMoney();
    }

    /**
     * Lock a wallet (prevent operations).
     */
    public function lock(Wallet $wallet): void
    {
        $wallet->update(['locked_at' => now()]);
    }

    /**
     * Unlock a wallet.
     */
    public function unlock(Wallet $wallet): void
    {
        $wallet->update(['locked_at' => null]);
    }
}
