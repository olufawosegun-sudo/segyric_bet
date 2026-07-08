<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DTOs\WebhookResult;
use App\Enums\DepositStatus;
use App\Enums\WithdrawalStatus;
use App\Models\Deposit;
use App\Models\Withdrawal;
use App\Services\AuditLogger;
use App\Services\DepositService;
use App\Services\Payments\PaymentProviderRegistry;
use App\Services\WithdrawalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function __construct(
        private readonly PaymentProviderRegistry $providerRegistry,
        private readonly DepositService $depositService,
        private readonly WithdrawalService $withdrawalService,
        private readonly AuditLogger $auditLogger,
    ) {}

    /**
     * Handle incoming webhook from a payment provider.
     *
     * POST /webhooks/{provider}
     *
     * All processing is synchronous here — in production,
     * dispatch to a queue job for reliability.
     */
    public function handle(Request $request, string $provider): JsonResponse
    {
        Log::info("Webhook received from [{$provider}]", [
            'headers' => $request->headers->all(),
        ]);

        try {
            $providerInstance = $this->providerRegistry->resolveByName($provider);
        } catch (\InvalidArgumentException) {
            Log::warning("Webhook received for unknown provider: {$provider}");
            return response()->json(['error' => 'Unknown provider'], 404);
        }

        $signature = $request->header('Stripe-Signature')
            ?? $request->header('X-TL-Webhook-Timestamp')
            ?? $request->header('X-Signature')
            ?? '';

        $payload = $request->all();

        $result = $providerInstance->handleWebhook($payload, $signature);

        if (!$result->processed) {
            Log::info("Webhook ignored: {$result->failureReason}", [
                'event_id' => $result->eventId,
                'provider' => $provider,
            ]);
            return response()->json(['status' => 'ignored']);
        }

        // Process the webhook result
        $this->processWebhookResult($result, $provider, $payload);

        return response()->json(['status' => 'processed']);
    }

    private function processWebhookResult(WebhookResult $result, string $provider, array $payload): void
    {
        if ($result->transactionType === 'deposit') {
            $this->processDepositWebhook($result, $provider, $payload);
        } elseif ($result->transactionType === 'withdrawal') {
            $this->processWithdrawalWebhook($result, $provider, $payload);
        }
    }

    private function processDepositWebhook(WebhookResult $result, string $provider, array $payload): void
    {
        $deposit = Deposit::where('provider_reference', $result->providerReference)->first();

        if (!$deposit) {
            Log::warning("Webhook references unknown deposit", [
                'provider_reference' => $result->providerReference,
                'provider' => $provider,
            ]);
            return;
        }

        // Already in a final state — idempotent
        if ($deposit->status->isFinal()) {
            return;
        }

        $this->auditLogger->logWebhook('deposit', $deposit->id, $result->newStatus ?? '', $payload);

        match ($result->newStatus) {
            'succeeded' => $this->depositService->completeDeposit($deposit),
            'failed' => $deposit->transitionTo(DepositStatus::Failed),
            default => null,
        };
    }

    private function processWithdrawalWebhook(WebhookResult $result, string $provider, array $payload): void
    {
        $withdrawal = Withdrawal::where('provider_reference', $result->providerReference)->first();

        if (!$withdrawal) {
            Log::warning("Webhook references unknown withdrawal", [
                'provider_reference' => $result->providerReference,
                'provider' => $provider,
            ]);
            return;
        }

        if ($withdrawal->status->isFinal()) {
            return;
        }

        $this->auditLogger->logWebhook('withdrawal', $withdrawal->id, $result->newStatus ?? '', $payload);

        match ($result->newStatus) {
            'succeeded' => $this->withdrawalService->completeWithdrawal($withdrawal),
            'failed' => $this->withdrawalService->failWithdrawal(
                $withdrawal,
                $result->failureReason ?? 'Provider reported failure'
            ),
            default => null,
        };
    }
}
