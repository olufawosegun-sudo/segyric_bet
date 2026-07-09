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
use App\Models\PaymentMethod;
use Illuminate\Support\Facades\Log;

/**
 * Stripe provider for card payments, Apple Pay, and Google Pay.
 *
 * PAN never touches our server — Stripe Elements creates pm_xxx tokens client-side.
 * 3DS is enforced via the Stripe API (SCA compliance).
 */
class StripeCardProvider implements PaymentProviderInterface
{
    public function supports(PaymentMethodType $type): bool
    {
        return in_array($type, [
            PaymentMethodType::Card,
            PaymentMethodType::ApplePay,
            PaymentMethodType::GooglePay,
            PaymentMethodType::BankTransfer,
            PaymentMethodType::InstantBankTransfer,
        ]);
    }

    public function createDeposit(DepositData $data): ProviderResult
    {
        try {
            $secret = config('services.stripe.secret') ?? '';
            if (str_contains($secret, 'placeholder') || str_contains($secret, 'YOUR_SECRET_KEY') || empty($secret)) {
                $ref = 'mock_pi_stripe_' . \Illuminate\Support\Str::random(16);
                // Return a mock result for local development or testing with placeholder keys
                return ProviderResult::requiresAction(
                    providerReference: $ref,
                    redirectUrl: route('wallet.deposit') . '?session_id=mock_cs_stripe_' . \Illuminate\Support\Str::random(16) . '&success=true',
                    metadata: ['mock' => true]
                );
            }

            $stripe = new \Stripe\StripeClient($secret);

            // Get or create Stripe customer for this user
            $user = \App\Models\User::findOrFail($data->userId);
            $customerId = $this->getOrCreateStripeCustomer($stripe, $user);

            // Build PaymentIntent params
            $params = [
                'amount' => $data->amount->toMinorUnits(),
                'currency' => strtolower($data->amount->currency),
                'customer' => $customerId,
                'confirmation_method' => 'manual',
                'confirm' => false,
                'metadata' => [
                    'segyric_user_id' => $data->userId,
                    'segyric_wallet_id' => $data->walletId,
                    'idempotency_key' => $data->idempotencyKey,
                ],
            ];

            // If user selected a saved payment method, use direct PaymentIntent confirm
            if ($data->paymentMethodId) {
                $params = [
                    'amount' => $data->amount->toMinorUnits(),
                    'currency' => strtolower($data->amount->currency),
                    'customer' => $customerId,
                    'confirmation_method' => 'manual',
                    'confirm' => true,
                    'metadata' => [
                        'segyric_user_id' => $data->userId,
                        'segyric_wallet_id' => $data->walletId,
                        'idempotency_key' => $data->idempotencyKey,
                    ],
                ];
                $method = PaymentMethod::findOrFail($data->paymentMethodId);
                $params['payment_method'] = $method->token;
                $params['return_url'] = route('wallet.deposit') . '?payment_intent={PAYMENT_INTENT_ID}';

                $intent = $stripe->paymentIntents->create($params, [
                    'idempotency_key' => $data->idempotencyKey,
                ]);

                // Determine result based on intent status
                return match ($intent->status) {
                    'requires_action', 'requires_source_action' => ProviderResult::requiresAction(
                        providerReference: $intent->id,
                        redirectUrl: $intent->next_action?->redirect_to_url?->url ?? '',
                        metadata: [
                            'client_secret' => $intent->client_secret,
                            'status' => $intent->status,
                        ],
                    ),
                    'requires_payment_method', 'requires_confirmation' => ProviderResult::processing(
                        providerReference: $intent->id,
                        metadata: [
                            'client_secret' => $intent->client_secret,
                            'status' => $intent->status,
                        ],
                    ),
                    'processing' => ProviderResult::processing(
                        providerReference: $intent->id,
                        feeMinor: $this->calculateFee($data->amount->toMinorUnits()),
                        metadata: ['status' => $intent->status],
                    ),
                    'succeeded' => ProviderResult::succeeded(
                        providerReference: $intent->id,
                        feeMinor: $this->calculateFee($data->amount->toMinorUnits()),
                        metadata: ['status' => $intent->status],
                    ),
                    default => ProviderResult::failed(
                        providerReference: $intent->id,
                        reason: "Unexpected intent status: {$intent->status}",
                    ),
                };
            }

            // Determine Stripe payment_method_types based on the selected method
            $stripeMethodTypes = match ($data->methodType) {
                PaymentMethodType::BankTransfer,
                PaymentMethodType::InstantBankTransfer => ['customer_balance'],
                PaymentMethodType::ApplePay,
                PaymentMethodType::GooglePay => ['card'],
                default => ['card'],
            };

            // Build Checkout Session params
            $sessionParams = [
                'payment_method_types' => $stripeMethodTypes,
                'line_items' => [[
                    'price_data' => [
                        'currency' => strtolower($data->amount->currency),
                        'product_data' => [
                            'name' => 'Wallet Deposit',
                        ],
                        'unit_amount' => $data->amount->toMinorUnits(),
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('wallet.deposit') . '?session_id={CHECKOUT_SESSION_ID}&success=true',
                'cancel_url' => route('wallet.deposit') . '?success=false',
                'metadata' => [
                    'segyric_user_id' => $data->userId,
                    'segyric_wallet_id' => $data->walletId,
                    'idempotency_key' => $data->idempotencyKey,
                ],
            ];

            // For bank transfers via customer_balance, add payment_method_options
            if (in_array('customer_balance', $stripeMethodTypes)) {
                $sessionParams['payment_method_options'] = [
                    'customer_balance' => [
                        'funding_type' => 'bank_transfer',
                        'bank_transfer' => [
                            'type' => 'gb_bank_transfer',
                        ],
                    ],
                ];
                $sessionParams['customer'] = $customerId;
            }

            $session = $stripe->checkout->sessions->create($sessionParams);

            return ProviderResult::requiresAction(
                providerReference: $session->payment_intent ?? $session->id,
                redirectUrl: $session->url,
                metadata: [
                    'session_id' => $session->id,
                ]
            );
        } catch (\Stripe\Exception\CardException $e) {
            return ProviderResult::failed(
                providerReference: $e->getStripeParam() ?? 'unknown',
                reason: $e->getMessage(),
                metadata: ['stripe_code' => $e->getStripeCode()],
            );
        } catch (\Throwable $e) {
            Log::error('Stripe createDeposit failed', [
                'error' => $e->getMessage(),
                'user_id' => $data->userId,
            ]);
            return ProviderResult::failed(
                providerReference: 'error',
                reason: 'Payment processing temporarily unavailable. Please try again.',
            );
        }
    }

    public function confirmDeposit(string $providerReference): ProviderResult
    {
        try {
            $stripe = new \Stripe\StripeClient(config('services.stripe.secret'));
            $intent = $stripe->paymentIntents->confirm($providerReference);

            return match ($intent->status) {
                'succeeded' => ProviderResult::succeeded(
                    providerReference: $intent->id,
                    feeMinor: $this->calculateFee($intent->amount),
                ),
                'processing' => ProviderResult::processing(
                    providerReference: $intent->id,
                ),
                'requires_action' => ProviderResult::requiresAction(
                    providerReference: $intent->id,
                    redirectUrl: $intent->next_action?->redirect_to_url?->url ?? '',
                ),
                default => ProviderResult::failed(
                    providerReference: $intent->id,
                    reason: "Confirmation resulted in status: {$intent->status}",
                ),
            };
        } catch (\Throwable $e) {
            Log::error('Stripe confirmDeposit failed', ['error' => $e->getMessage()]);
            return ProviderResult::failed(
                providerReference: $providerReference,
                reason: $e->getMessage(),
            );
        }
    }

    public function createWithdrawal(WithdrawalData $data): ProviderResult
    {
        // Stripe payouts go to connected accounts or via Transfers
        // For card withdrawals, we'd use Stripe's Instant Payouts or refunds
        // This is a simplified implementation
        try {
            $stripe = new \Stripe\StripeClient(config('services.stripe.secret'));
            $method = PaymentMethod::findOrFail($data->paymentMethodId);

            // Use Stripe Transfers or Payouts based on method type
            $payout = $stripe->payouts->create([
                'amount' => $data->amount->toMinorUnits(),
                'currency' => strtolower($data->amount->currency),
                'metadata' => [
                    'segyric_user_id' => $data->userId,
                    'idempotency_key' => $data->idempotencyKey,
                ],
            ], [
                'idempotency_key' => 'wd_' . $data->idempotencyKey,
            ]);

            return ProviderResult::processing(
                providerReference: $payout->id,
                metadata: [
                    'arrival_date' => $payout->arrival_date,
                    'status' => $payout->status,
                ],
            );
        } catch (\Throwable $e) {
            Log::error('Stripe createWithdrawal failed', ['error' => $e->getMessage()]);
            return ProviderResult::failed(
                providerReference: 'error',
                reason: 'Withdrawal processing temporarily unavailable.',
            );
        }
    }

    public function handleWebhook(array $payload, string $signature): WebhookResult
    {
        try {
            // Verify webhook signature
            $webhookSecret = config('services.stripe.webhook_secret');
            $event = \Stripe\Webhook::constructEvent(
                json_encode($payload),
                $signature,
                $webhookSecret,
            );

            $eventId = $event->id;
            $object = $event->data->object;

            return match ($event->type) {
                'payment_intent.succeeded' => WebhookResult::processed(
                    eventId: $eventId,
                    transactionType: 'deposit',
                    providerReference: $object->id,
                    newStatus: 'succeeded',
                    metadata: ['amount' => $object->amount],
                ),
                'payment_intent.payment_failed' => WebhookResult::processed(
                    eventId: $eventId,
                    transactionType: 'deposit',
                    providerReference: $object->id,
                    newStatus: 'failed',
                    metadata: ['failure_message' => $object->last_payment_error?->message],
                ),
                'payout.paid' => WebhookResult::processed(
                    eventId: $eventId,
                    transactionType: 'withdrawal',
                    providerReference: $object->id,
                    newStatus: 'succeeded',
                ),
                'payout.failed' => WebhookResult::processed(
                    eventId: $eventId,
                    transactionType: 'withdrawal',
                    providerReference: $object->id,
                    newStatus: 'failed',
                    metadata: ['failure_message' => $object->failure_message],
                ),
                default => WebhookResult::ignored($eventId, "Unhandled event type: {$event->type}"),
            };
        } catch (\Stripe\Exception\SignatureVerificationException) {
            return WebhookResult::ignored('invalid', 'Invalid webhook signature');
        } catch (\Throwable $e) {
            Log::error('Stripe webhook processing failed', ['error' => $e->getMessage()]);
            return WebhookResult::ignored('error', $e->getMessage());
        }
    }

    public function tokenizeMethod(TokenizeData $data): TokenizeResult
    {
        try {
            $stripe = new \Stripe\StripeClient(config('services.stripe.secret'));

            // The providerToken is a Stripe PaymentMethod ID (pm_xxx)
            // created client-side via Stripe Elements
            $pm = $stripe->paymentMethods->retrieve($data->providerToken);

            return TokenizeResult::succeeded(
                token: $pm->id,
                lastFour: $pm->card?->last4,
                brand: $pm->card?->brand,
                expiresAt: $pm->card
                    ? sprintf('%04d-%02d-01', $pm->card->exp_year, $pm->card->exp_month)
                    : null,
                metadata: ['type' => $pm->type],
            );
        } catch (\Throwable $e) {
            return TokenizeResult::failed($e->getMessage());
        }
    }

    public function name(): string
    {
        return 'Stripe';
    }

    public function healthCheck(): bool
    {
        try {
            $stripe = new \Stripe\StripeClient(config('services.stripe.secret'));
            $stripe->balance->retrieve();
            return true;
        } catch (\Throwable) {
            return false;
        }
    }

    // ─── Private Helpers ────────────────────────────────────

    private function getOrCreateStripeCustomer(\Stripe\StripeClient $stripe, \App\Models\User $user): string
    {
        // Check if user already has a stripe_customer_id (would be stored on user)
        // For now, create a new one each time or look up by email
        $customers = $stripe->customers->search([
            'query' => "email:'{$user->email}'",
        ]);

        if ($customers->data && count($customers->data) > 0) {
            return $customers->data[0]->id;
        }

        $customer = $stripe->customers->create([
            'email' => $user->email,
            'name' => $user->full_name ?? $user->username,
            'metadata' => ['segyric_user_id' => $user->id],
        ]);

        return $customer->id;
    }

    private function calculateFee(int $amountMinor): int
    {
        $feeConfig = config('payments.fees.card', ['type' => 'percentage', 'value' => 150]);

        if ($feeConfig['type'] === 'percentage') {
            // value is in basis points: 150 = 1.5%
            return (int) round($amountMinor * $feeConfig['value'] / 10000);
        }

        return $feeConfig['value'];
    }
}
