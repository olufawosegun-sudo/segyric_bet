<?php

declare(strict_types=1);

namespace App\Services\Payments\Providers;

use App\Contracts\PaymentProviderInterface;
use App\DTOs\DepositData;
use App\DTOs\ProviderResult;
use App\DTOs\TokenizeData;
use App\DTOs\TokenizeResult;
use App\DTOs\WebhookResult;
use App\DTOs\WithdrawalData;
use App\Enums\PaymentMethodType;
use Illuminate\Support\Str;

/**
 * Fake provider for local development and Pest tests.
 *
 * Simulates all payment states. Configurable via constructor.
 */
class FakeProvider implements PaymentProviderInterface
{
    public function __construct(
        private readonly bool $shouldSucceed = true,
        private readonly bool $requires3ds = false,
        private readonly int $delayMs = 0,
    ) {}

    public function supports(PaymentMethodType $type): bool
    {
        return true; // Supports everything
    }

    public function createDeposit(DepositData $data): ProviderResult
    {
        if ($this->delayMs > 0) {
            usleep($this->delayMs * 1000);
        }

        $reference = 'fake_pi_' . Str::random(24);

        if ($this->requires3ds) {
            return ProviderResult::requiresAction(
                providerReference: $reference,
                redirectUrl: route('wallet.deposit') . '?fake_3ds=1&ref=' . $reference,
                metadata: ['provider' => 'fake', 'simulated_3ds' => true],
            );
        }

        if (!$this->shouldSucceed) {
            return ProviderResult::failed(
                providerReference: $reference,
                reason: 'Simulated failure from FakeProvider',
                metadata: ['provider' => 'fake'],
            );
        }

        return ProviderResult::processing(
            providerReference: $reference,
            feeMinor: 0,
            metadata: ['provider' => 'fake'],
        );
    }

    public function confirmDeposit(string $providerReference): ProviderResult
    {
        if (!$this->shouldSucceed) {
            return ProviderResult::failed(
                providerReference: $providerReference,
                reason: 'Simulated 3DS failure',
            );
        }

        return ProviderResult::succeeded(
            providerReference: $providerReference,
            feeMinor: 0,
            metadata: ['provider' => 'fake', 'confirmed' => true],
        );
    }

    public function createWithdrawal(WithdrawalData $data): ProviderResult
    {
        $reference = 'fake_po_' . Str::random(24);

        if (!$this->shouldSucceed) {
            return ProviderResult::failed(
                providerReference: $reference,
                reason: 'Simulated withdrawal failure',
            );
        }

        return ProviderResult::processing(
            providerReference: $reference,
            feeMinor: 0,
            metadata: ['provider' => 'fake', 'estimated_hours' => 1],
        );
    }

    public function handleWebhook(array $payload, string $signature): WebhookResult
    {
        $eventId = $payload['event_id'] ?? Str::uuid()->toString();

        return WebhookResult::processed(
            eventId: $eventId,
            transactionType: $payload['type'] ?? 'deposit',
            providerReference: $payload['reference'] ?? '',
            newStatus: $payload['status'] ?? 'succeeded',
        );
    }

    public function tokenizeMethod(TokenizeData $data): TokenizeResult
    {
        return TokenizeResult::succeeded(
            token: 'fake_tok_' . Str::random(16),
            lastFour: '4242',
            brand: 'visa',
            expiresAt: now()->addYears(3)->toDateString(),
            metadata: ['provider' => 'fake'],
        );
    }

    public function name(): string
    {
        return 'Fake (Development)';
    }

    public function healthCheck(): bool
    {
        return true;
    }
}
