<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\WithdrawalData;
use App\Enums\WithdrawalStatus;
use App\Models\PaymentMethod;
use App\Models\User;
use App\Models\Withdrawal;
use App\Services\Payments\PaymentProviderRegistry;
use App\Services\Security\TwoFactorService;
use App\ValueObjects\Money;
use App\ValueObjects\TransactionReference;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class WithdrawalService
{
    public function __construct(
        private readonly WalletService $walletService,
        private readonly PaymentStateMachine $stateMachine,
        private readonly PaymentProviderRegistry $providerRegistry,
        private readonly TwoFactorService $twoFactorService,
        private readonly AuditLogger $auditLogger,
    ) {}

    /**
     * Initiate a withdrawal.
     *
     * 1. Verifies 2FA
     * 2. Checks available balance
     * 3. Debits wallet immediately (pessimistic)
     * 4. Calls provider
     * 5. If provider fails → re-credits wallet
     */
    public function initiate(
        User $user,
        Money $amount,
        int $paymentMethodId,
        string $twoFactorCode,
        string $idempotencyKey,
        string $ipAddress = '',
        string $userAgent = '',
    ): Withdrawal {
        // Idempotency check
        $existing = Withdrawal::where('idempotency_key', $idempotencyKey)->first();
        if ($existing) {
            return $existing;
        }

        // Verify 2FA
        if (!$this->twoFactorService->verify($user, $twoFactorCode)) {
            throw new RuntimeException('Invalid verification code. Please try again.');
        }

        // Validate payment method ownership
        $paymentMethod = PaymentMethod::where('id', $paymentMethodId)
            ->where('user_id', $user->id)
            ->active()
            ->firstOrFail();

        if (!$paymentMethod->type->supportsWithdrawal()) {
            throw new RuntimeException("Withdrawals are not supported via {$paymentMethod->type->label()}.");
        }

        $wallet = $this->walletService->getOrCreate($user);

        // Validate amount
        $this->validateAmount($amount);

        return DB::transaction(function () use (
            $user, $wallet, $amount, $paymentMethod,
            $idempotencyKey, $ipAddress, $userAgent
        ) {
            // Debit wallet immediately (pessimistic lock)
            $this->walletService->debit($wallet, $amount, 'Withdrawal pending');

            // Resolve provider
            $region = $user->country ? strtoupper(substr($user->country, 0, 2)) : null;
            $provider = $this->providerRegistry->resolve($paymentMethod->type, $region);

            // Create withdrawal record
            $withdrawal = Withdrawal::create([
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'payment_method_id' => $paymentMethod->id,
                'reference' => TransactionReference::forWithdrawal()->value,
                'amount_minor' => $amount->toMinorUnits(),
                'currency' => $amount->currency,
                'status' => WithdrawalStatus::Created,
                'provider' => $provider->name(),
                'idempotency_key' => $idempotencyKey,
                'two_factor_verified_at' => now(),
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
            ]);

            $this->auditLogger->logCreated('withdrawal', $withdrawal->id, $user->id);

            // Call provider
            $data = new WithdrawalData(
                userId: $user->id,
                walletId: $wallet->id,
                amount: $amount,
                paymentMethodId: $paymentMethod->id,
                idempotencyKey: $idempotencyKey,
                twoFactorCode: '', // Already verified above
                ipAddress: $ipAddress,
                userAgent: $userAgent,
            );

            $result = $provider->createWithdrawal($data);

            $withdrawal->provider_reference = $result->providerReference;
            $withdrawal->metadata = $result->metadata;

            if ($result->feeMinor !== null) {
                $withdrawal->fee_minor = $result->feeMinor;
            }

            if ($result->isProcessing() || $result->success) {
                $withdrawal->save();
                $this->stateMachine->transitionWithdrawal($withdrawal, WithdrawalStatus::Processing);
            } else {
                // Provider failed → re-credit wallet
                $withdrawal->save();
                $this->walletService->credit($wallet, $amount, "Withdrawal failed — refund {$withdrawal->reference}");
                $this->stateMachine->transitionWithdrawal(
                    $withdrawal,
                    WithdrawalStatus::Failed,
                    ['reason' => $result->failureReason],
                );
            }

            return $withdrawal->refresh();
        });
    }

    /**
     * Complete a successful withdrawal (called by webhook handler).
     */
    public function completeWithdrawal(Withdrawal $withdrawal): void
    {
        if ($withdrawal->status === WithdrawalStatus::Succeeded) {
            return;
        }

        $this->stateMachine->transitionWithdrawal($withdrawal, WithdrawalStatus::Succeeded);
    }

    /**
     * Handle a failed withdrawal (called by webhook handler).
     * Re-credits the wallet.
     */
    public function failWithdrawal(Withdrawal $withdrawal, string $reason): void
    {
        if ($withdrawal->status->isFinal()) {
            return;
        }

        // Re-credit the wallet
        $wallet = $withdrawal->wallet;
        $amount = $withdrawal->amountAsMoney();
        $this->walletService->credit($wallet, $amount, "Withdrawal failed — refund {$withdrawal->reference}");

        $this->stateMachine->transitionWithdrawal(
            $withdrawal,
            WithdrawalStatus::Failed,
            ['reason' => $reason],
        );
    }

    private function validateAmount(Money $amount): void
    {
        $limits = config("payments.withdrawal_limits.{$amount->currency}");

        if (!$limits) {
            return;
        }

        if ($amount->toMinorUnits() < ($limits['min'] ?? 0)) {
            $min = Money::fromMinorUnits($limits['min'], $amount->currency);
            throw new RuntimeException("Minimum withdrawal is {$min->formatWithSymbol()}");
        }

        if ($amount->toMinorUnits() > ($limits['max'] ?? PHP_INT_MAX)) {
            $max = Money::fromMinorUnits($limits['max'], $amount->currency);
            throw new RuntimeException("Maximum withdrawal is {$max->formatWithSymbol()}");
        }
    }
}
