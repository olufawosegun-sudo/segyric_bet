<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\DepositData;
use App\Enums\DepositStatus;
use App\Enums\PaymentMethodType;
use App\Models\Deposit;
use App\Models\User;
use App\Services\Payments\PaymentProviderRegistry;
use App\ValueObjects\Money;
use App\ValueObjects\TransactionReference;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DepositService
{
    public function __construct(
        private readonly WalletService $walletService,
        private readonly PaymentStateMachine $stateMachine,
        private readonly PaymentProviderRegistry $providerRegistry,
        private readonly AuditLogger $auditLogger,
    ) {}

    /**
     * Initiate a deposit.
     *
     * 1. Validates limits and KYC
     * 2. Creates Deposit record in 'created' status
     * 3. Calls provider
     * 4. Transitions state based on provider result
     */
    public function initiate(
        User $user,
        Money $amount,
        PaymentMethodType $methodType,
        string $idempotencyKey,
        ?int $paymentMethodId = null,
        ?string $promoCode = null,
        string $ipAddress = '',
        string $userAgent = '',
    ): Deposit {
        // Check for existing deposit with same idempotency key
        $existing = Deposit::where('idempotency_key', $idempotencyKey)->first();
        if ($existing) {
            return $existing;
        }

        $wallet = $this->walletService->getOrCreate($user);

        // Validate deposit limits
        $this->validateLimits($user, $amount);

        // Validate amount range
        $this->validateAmountRange($amount);

        // Resolve provider
        $region = $user->country ? strtoupper(substr($user->country, 0, 2)) : null;
        $provider = $this->providerRegistry->resolve($methodType, $region);

        return DB::transaction(function () use (
            $user, $wallet, $amount, $methodType, $provider,
            $idempotencyKey, $paymentMethodId, $promoCode, $ipAddress, $userAgent
        ) {
            // Create the deposit record
            $deposit = Deposit::create([
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'payment_method_id' => $paymentMethodId,
                'reference' => TransactionReference::forDeposit()->value,
                'amount_minor' => $amount->toMinorUnits(),
                'currency' => $amount->currency,
                'status' => DepositStatus::Created,
                'provider' => $provider->name(),
                'idempotency_key' => $idempotencyKey,
                'promo_code' => $promoCode,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'expires_at' => now()->addMinutes(
                    config('payments.security.payment_intent_expiry_minutes', 15)
                ),
            ]);

            $this->auditLogger->logCreated('deposit', $deposit->id, $user->id);

            // Call the provider
            $depositData = new DepositData(
                userId: $user->id,
                walletId: $wallet->id,
                amount: $amount,
                methodType: $methodType,
                paymentMethodId: $paymentMethodId,
                idempotencyKey: $idempotencyKey,
                promoCode: $promoCode,
                ipAddress: $ipAddress,
                userAgent: $userAgent,
            );

            $result = $provider->createDeposit($depositData);

            // Update deposit with provider reference
            $deposit->provider_reference = $result->providerReference;
            $deposit->metadata = $result->metadata;

            if ($result->feeMinor !== null) {
                $deposit->fee_minor = $result->feeMinor;
            }

            // Transition based on provider result
            if ($result->isRequiresAction()) {
                $deposit->requires_action_url = $result->redirectUrl;
                $deposit->save();
                $this->stateMachine->transitionDeposit($deposit, DepositStatus::RequiresAction);
            } elseif ($result->isProcessing()) {
                $deposit->save();
                $this->stateMachine->transitionDeposit($deposit, DepositStatus::Processing);
            } elseif ($result->success) {
                $deposit->save();
                $this->stateMachine->transitionDeposit($deposit, DepositStatus::Processing);
                $this->completeDeposit($deposit);
            } else {
                $deposit->save();
                $this->stateMachine->transitionDeposit(
                    $deposit,
                    DepositStatus::Failed,
                    ['reason' => $result->failureReason],
                );
            }

            return $deposit->refresh();
        });
    }

    /**
     * Complete a successful deposit: credit the wallet, record limit usage.
     */
    public function completeDeposit(Deposit $deposit): void
    {
        if ($deposit->status === DepositStatus::Succeeded) {
            return; // Already completed — idempotent
        }

        $wallet = $deposit->wallet;
        $netAmount = $deposit->netAmountAsMoney();

        // Credit wallet
        $this->walletService->credit($wallet, $netAmount, "Deposit {$deposit->reference}");

        // Record against limits
        $limit = $deposit->user->depositLimit;
        $limit?->recordDeposit($deposit->amount_minor);

        // Transition to succeeded
        $this->stateMachine->transitionDeposit($deposit, DepositStatus::Succeeded);
    }

    private function validateLimits(User $user, Money $amount): void
    {
        $limit = $user->depositLimit;

        if ($limit && $limit->wouldExceed($amount->toMinorUnits())) {
            throw new RuntimeException(
                'This deposit would exceed your spending limits. '
                . 'Daily remaining: ' . Money::fromMinorUnits($limit->dailyRemaining(), $amount->currency)->formatWithSymbol()
            );
        }
    }

    private function validateAmountRange(Money $amount): void
    {
        $limits = config("payments.deposit_limits.{$amount->currency}");

        if (!$limits) {
            return; // No limits configured for this currency
        }

        if ($amount->toMinorUnits() < ($limits['min'] ?? 0)) {
            $min = Money::fromMinorUnits($limits['min'], $amount->currency);
            throw new RuntimeException("Minimum deposit is {$min->formatWithSymbol()}");
        }

        if ($amount->toMinorUnits() > ($limits['max'] ?? PHP_INT_MAX)) {
            $max = Money::fromMinorUnits($limits['max'], $amount->currency);
            throw new RuntimeException("Maximum deposit is {$max->formatWithSymbol()}");
        }
    }
}
