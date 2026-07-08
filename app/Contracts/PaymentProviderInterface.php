<?php

declare(strict_types=1);

namespace App\Contracts;

use App\DTOs\DepositData;
use App\DTOs\ProviderResult;
use App\DTOs\TokenizeData;
use App\DTOs\TokenizeResult;
use App\DTOs\WebhookResult;
use App\DTOs\WithdrawalData;
use App\Enums\PaymentMethodType;

/**
 * Every payment provider must implement this interface.
 *
 * Adding or removing a provider must NOT touch core flow code.
 * Register new providers in config/payments.php only.
 */
interface PaymentProviderInterface
{
    /**
     * Whether this provider handles the given payment method type.
     */
    public function supports(PaymentMethodType $type): bool;

    /**
     * Initiate a deposit with the provider.
     * Returns a ProviderResult indicating next action (redirect, processing, etc.)
     */
    public function createDeposit(DepositData $data): ProviderResult;

    /**
     * Confirm a deposit after user has completed a required action (e.g. 3DS).
     */
    public function confirmDeposit(string $providerReference): ProviderResult;

    /**
     * Initiate a withdrawal (payout) to the user.
     */
    public function createWithdrawal(WithdrawalData $data): ProviderResult;

    /**
     * Process an incoming webhook payload from this provider.
     * Must be idempotent by event ID.
     */
    public function handleWebhook(array $payload, string $signature): WebhookResult;

    /**
     * Tokenize a payment method (store card/bank for future use).
     */
    public function tokenizeMethod(TokenizeData $data): TokenizeResult;

    /**
     * Human-readable provider name.
     */
    public function name(): string;

    /**
     * Check if the provider's API is reachable.
     */
    public function healthCheck(): bool;
}
