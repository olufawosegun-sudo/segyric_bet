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
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Open Banking provider (TrueLayer example implementation).
 *
 * Supports bank transfers and instant bank transfers via
 * Open Banking / Faster Payments / SEPA in UK and EU.
 */
class OpenBankingProvider implements PaymentProviderInterface
{
    private string $baseUrl;
    private string $clientId;
    private string $clientSecret;

    public function __construct()
    {
        $this->baseUrl = config('services.truelayer.base_url', 'https://api.truelayer-sandbox.com');
        $this->clientId = config('services.truelayer.client_id', '');
        $this->clientSecret = config('services.truelayer.client_secret', '');
    }

    public function supports(PaymentMethodType $type): bool
    {
        return in_array($type, [
            PaymentMethodType::BankTransfer,
            PaymentMethodType::InstantBankTransfer,
        ]);
    }

    public function createDeposit(DepositData $data): ProviderResult
    {
        if (empty($this->clientId) || empty($this->clientSecret)) {
            $paymentId = 'mock_ob_truelayer_' . \Illuminate\Support\Str::random(16);
            $hppUrl = route('wallet.deposit') . '?session_id=mock_cs_ob_' . \Illuminate\Support\Str::random(16) . '&success=true';

            return ProviderResult::requiresAction(
                providerReference: $paymentId,
                redirectUrl: $hppUrl,
                metadata: ['resource_token' => 'mock_token'],
            );
        }

        try {
            $accessToken = $this->getAccessToken();

            $response = Http::withToken($accessToken)
                ->timeout(10)
                ->post("{$this->baseUrl}/payments", [
                    'amount_in_minor' => $data->amount->toMinorUnits(),
                    'currency' => $data->amount->currency,
                    'payment_method' => [
                        'type' => 'bank_transfer',
                        'provider_selection' => [
                            'type' => 'user_selected',
                        ],
                        'beneficiary' => [
                            'type' => 'merchant_account',
                            'merchant_account_id' => config('services.truelayer.merchant_account_id'),
                        ],
                    ],
                    'user' => [
                        'id' => (string) $data->userId,
                    ],
                    'metadata' => [
                        'idempotency_key' => $data->idempotencyKey,
                    ],
                ]);

            if ($response->successful()) {
                $body = $response->json();
                $paymentId = $body['id'] ?? '';
                $redirectUri = $body['resource_token'] ?? '';

                // TrueLayer requires redirect to their hosted payment page
                $hppUrl = str_replace('api.', 'payment.', $this->baseUrl)
                    . '/payments#payment_id=' . $paymentId
                    . '&resource_token=' . $redirectUri
                    . '&return_uri=' . urlencode(route('wallet.deposit') . '?ob_ref=' . $paymentId);

                return ProviderResult::requiresAction(
                    providerReference: $paymentId,
                    redirectUrl: $hppUrl,
                    metadata: ['resource_token' => $redirectUri],
                );
            }

            return ProviderResult::failed(
                providerReference: 'error',
                reason: 'Open Banking request failed: ' . $response->body(),
            );
        } catch (\Throwable $e) {
            Log::error('OpenBanking createDeposit failed', ['error' => $e->getMessage()]);
            return ProviderResult::failed(
                providerReference: 'error',
                reason: 'Bank transfer temporarily unavailable. Please try again.',
            );
        }
    }

    public function confirmDeposit(string $providerReference): ProviderResult
    {
        try {
            $accessToken = $this->getAccessToken();

            $response = Http::withToken($accessToken)
                ->timeout(10)
                ->get("{$this->baseUrl}/payments/{$providerReference}");

            if ($response->successful()) {
                $status = $response->json('status');

                return match ($status) {
                    'executed' => ProviderResult::succeeded(
                        providerReference: $providerReference,
                        feeMinor: 0,
                    ),
                    'failed' => ProviderResult::failed(
                        providerReference: $providerReference,
                        reason: $response->json('failure_reason', 'Payment failed'),
                    ),
                    default => ProviderResult::processing(
                        providerReference: $providerReference,
                    ),
                };
            }

            return ProviderResult::failed(
                providerReference: $providerReference,
                reason: 'Unable to confirm payment status',
            );
        } catch (\Throwable $e) {
            Log::error('OpenBanking confirmDeposit failed', ['error' => $e->getMessage()]);
            return ProviderResult::failed(
                providerReference: $providerReference,
                reason: $e->getMessage(),
            );
        }
    }

    public function createWithdrawal(WithdrawalData $data): ProviderResult
    {
        try {
            $accessToken = $this->getAccessToken();

            $response = Http::withToken($accessToken)
                ->timeout(10)
                ->post("{$this->baseUrl}/payouts", [
                    'amount_in_minor' => $data->amount->toMinorUnits(),
                    'currency' => $data->amount->currency,
                    'merchant_account_id' => config('services.truelayer.merchant_account_id'),
                    'beneficiary' => [
                        'type' => 'external_account',
                        // Account details would come from the payment method
                    ],
                ]);

            if ($response->successful()) {
                return ProviderResult::processing(
                    providerReference: $response->json('id', ''),
                    feeMinor: 0,
                );
            }

            return ProviderResult::failed(
                providerReference: 'error',
                reason: 'Withdrawal request failed',
            );
        } catch (\Throwable $e) {
            Log::error('OpenBanking createWithdrawal failed', ['error' => $e->getMessage()]);
            return ProviderResult::failed(
                providerReference: 'error',
                reason: 'Withdrawal temporarily unavailable.',
            );
        }
    }

    public function handleWebhook(array $payload, string $signature): WebhookResult
    {
        // TrueLayer webhook verification would use their signing key
        $eventId = $payload['event_id'] ?? '';
        $type = $payload['type'] ?? '';

        return match ($type) {
            'payment_executed' => WebhookResult::processed(
                eventId: $eventId,
                transactionType: 'deposit',
                providerReference: $payload['payment_id'] ?? '',
                newStatus: 'succeeded',
            ),
            'payment_failed' => WebhookResult::processed(
                eventId: $eventId,
                transactionType: 'deposit',
                providerReference: $payload['payment_id'] ?? '',
                newStatus: 'failed',
            ),
            default => WebhookResult::ignored($eventId, "Unhandled event: {$type}"),
        };
    }

    public function tokenizeMethod(TokenizeData $data): TokenizeResult
    {
        // Open Banking doesn't tokenize in the same way — bank accounts
        // are selected per-transaction via the HPP
        return TokenizeResult::succeeded(
            token: 'ob_bank_' . $data->providerToken,
            bankName: 'Connected Bank Account',
            metadata: ['provider' => 'truelayer'],
        );
    }

    public function name(): string
    {
        return 'Open Banking (TrueLayer)';
    }

    public function healthCheck(): bool
    {
        try {
            $response = Http::timeout(5)->get($this->baseUrl . '/api/status');
            return $response->successful();
        } catch (\Throwable) {
            return false;
        }
    }

    private function getAccessToken(): string
    {
        // In production, cache this token
        $response = Http::post("{$this->baseUrl}/connect/token", [
            'grant_type' => 'client_credentials',
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'scope' => 'payments',
        ]);

        return $response->json('access_token', '');
    }
}
