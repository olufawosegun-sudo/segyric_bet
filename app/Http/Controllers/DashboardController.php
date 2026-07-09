<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        // Trigger live matches fetch if empty
        if (DB::table('live_matches')->count() === 0) {
            Artisan::call('sports:fetch');
        }

        // Fetch user's wallet
        $wallet = DB::table('wallets')->where('user_id', $user->id)->first();
        $totalBalance = $wallet ? (($wallet->balance + $wallet->bonus_balance) / 100) : 0;
        $currencySymbol = $this->getCurrencySymbol($user->currency);

        // Fetch and map database live matches
        $dbMatches = DB::table('live_matches')
            ->orderByRaw("status = 'live' DESC")
            ->orderBy('commence_time', 'asc')
            ->get();
        $liveMatches = $dbMatches->map(function ($match) {
            $sportCat = $this->getSportCategory($match->sport_key);
            return [
                'id' => $match->id,
                'sport' => $sportCat,
                'league' => $match->sport_title,
                'teamA' => $match->home_team,
                'teamB' => $match->away_team,
                'oddA' => $match->odds_home ? number_format($match->odds_home, 2) : '1.00',
                'oddX' => $match->odds_draw ? number_format($match->odds_draw, 2) : '-',
                'oddB' => $match->odds_away ? number_format($match->odds_away, 2) : '1.00',
                'state' => '',
                'volume' => '₦' . rand(5, 50) . 'M',
                'status' => $match->status,
                'time' => date('H:i', strtotime($match->commence_time)),
                'date' => date('d M', strtotime($match->commence_time)),
                'prediction' => $this->getRandomPrediction($sportCat, $match->home_team, $match->away_team)
            ];
        })->toArray();

        return view('dashboard', compact('user', 'wallet', 'totalBalance', 'currencySymbol', 'liveMatches'));
    }

    /**
     * Process a deposit — adds funds to the user's wallet AND records in the database.
     */
    public function deposit(Request $request)
    {
        $catalog = app(\App\Services\Payments\PaymentMethodCatalog::class);
        $methodKeys = $catalog->all()->pluck('slug')->toArray();
        $methodKeys[] = 'transfer';

        $request->validate([
            'amount' => 'required|numeric|min:1|max:10000000',
            'method' => 'required|string|in:' . implode(',', $methodKeys),
        ]);

        $user = Auth::user();
        $amountFloat = (float) $request->input('amount');
        $method = $request->input('method');
        $currency = $user->currency ?? 'NGN';

        $methodTypeSlug = $method === 'transfer' ? 'bank_transfer' : $method;
        $type = \App\Enums\PaymentMethodType::tryFrom($methodTypeSlug);

        if (!$type) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid payment method.',
            ], 400);
        }

        $idempotencyKey = 'dep-' . $user->id . '-' . md5($amountFloat . $method . now()->format('YmdHi'));
        $money = \App\ValueObjects\Money::fromMinorUnits((int) ($amountFloat * 100), $currency);

        try {
            $depositService = app(\App\Services\DepositService::class);
            $deposit = $depositService->initiate(
                user: $user,
                amount: $money,
                methodType: $type,
                idempotencyKey: $idempotencyKey,
                ipAddress: $request->ip() ?? '',
                userAgent: $request->userAgent() ?? '',
            );

            // If Stripe/etc requires action (redirect to Stripe-hosted checkout session page)
            if ($deposit->status === \App\Enums\DepositStatus::RequiresAction) {
                return response()->json([
                    'success' => true,
                    'requires_action' => true,
                    'redirect_url' => $deposit->requires_action_url,
                    'reference' => $deposit->reference,
                    'method' => $method,
                ]);
            }

            // For FakeProvider (or immediate processors), automatically complete it locally
            if ($deposit->provider === 'fake' || $deposit->status === \App\Enums\DepositStatus::Processing) {
                $depositService->completeDeposit($deposit);
                $deposit->refresh();
            }

            if ($deposit->status === \App\Enums\DepositStatus::Succeeded) {
                // Re-fetch wallet via raw DB to get the actual decimal balance (major units)
                $freshWallet  = DB::table('wallets')->where('user_id', $user->id)->first();
                $newBal       = (float) (($freshWallet->balance ?? 0) / 100);
                $newBonus     = (float) (($freshWallet->bonus_balance ?? 0) / 100);
                return response()->json([
                    'success'          => true,
                    'message'          => 'Deposit successful!',
                    'balance'          => $newBal,
                    'bonus_balance'    => $newBonus,
                    'total_balance'    => $newBal + $newBonus,
                    'amount_deposited' => $amountFloat,
                    'reference'        => $deposit->reference,
                    'method'           => $method,
                    'currency_symbol'  => $this->getCurrencySymbol($currency),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Deposit is being processed or failed.',
            ], 400);

        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('DashboardController deposit failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'Deposit failed. Please try again.',
            ], 500);
        }
    }

    /**
     * Verify a Stripe Checkout Session status and complete the deposit.
     */
    public function verifyDeposit(Request $request)
    {
        $sessionId = $request->input('session_id');
        if (!$sessionId) {
            return response()->json(['success' => false, 'message' => 'Session ID is required.'], 400);
        }

        try {
            if (str_starts_with($sessionId, 'mock_cs_')) {
                $user = auth()->user();
                $deposit = \App\Models\Deposit::where('user_id', $user->id)
                    ->where('status', \App\Enums\DepositStatus::RequiresAction)
                    ->orderByDesc('created_at')
                    ->first();

                if ($deposit) {
                    if ($deposit->status !== \App\Enums\DepositStatus::Succeeded) {
                        app(\App\Services\DepositService::class)->completeDeposit($deposit);
                    }

                    $freshWallet  = DB::table('wallets')->where('user_id', $user->id)->first();
                    $newBal       = (float) (($freshWallet->balance ?? 0) / 100);
                    $newBonus     = (float) (($freshWallet->bonus_balance ?? 0) / 100);

                    return response()->json([
                        'success'       => true,
                        'message'       => 'Deposit successful!',
                        'amount'        => $deposit->amount_minor / 100,
                        'reference'     => $deposit->reference,
                        'balance'       => $newBal,
                        'bonus_balance' => $newBonus,
                        'total_balance' => $newBal + $newBonus,
                    ]);
                }

                return response()->json(['success' => false, 'message' => 'No matching mock deposit found.'], 400);
            }

            $stripe = new \Stripe\StripeClient(config('services.stripe.secret'));
            $session = $stripe->checkout->sessions->retrieve($sessionId);

            if ($session->payment_status === 'paid') {
                $deposit = \App\Models\Deposit::where('provider_reference', $session->payment_intent)
                    ->orWhere('idempotency_key', $session->metadata->idempotency_key)
                    ->first();

                if ($deposit) {
                    if ($deposit->status !== \App\Enums\DepositStatus::Succeeded) {
                        app(\App\Services\DepositService::class)->completeDeposit($deposit);
                    }

                    $user = auth()->user();
                    $freshWallet  = DB::table('wallets')->where('user_id', $user->id)->first();
                    $newBal       = (float) (($freshWallet->balance ?? 0) / 100);
                    $newBonus     = (float) (($freshWallet->bonus_balance ?? 0) / 100);

                    return response()->json([
                        'success'       => true,
                        'message'       => 'Deposit successful!',
                        'amount'        => $deposit->amount_minor / 100,
                        'reference'     => $deposit->reference,
                        'balance'       => $newBal,
                        'bonus_balance' => $newBonus,
                        'total_balance' => $newBal + $newBonus,
                    ]);
                }
            }

            return response()->json(['success' => false, 'message' => 'Payment has not been completed.']);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }


    /**
     * Process a withdrawal — deducts funds from the user's wallet AND records in the database.
     */
    public function withdraw(Request $request)
    {
        $catalog = app(\App\Services\Payments\PaymentMethodCatalog::class);
        $methodKeys = $catalog->all()->pluck('slug')->toArray();
        $methodKeys[] = 'transfer';

        $request->validate([
            'amount' => 'required|numeric|min:1|max:10000000',
            'method' => 'required|string|in:' . implode(',', $methodKeys),
        ]);

        $user     = Auth::user();
        $amount   = (float) $request->input('amount');
        $method   = $request->input('method');
        $currency = $user->currency ?? 'NGN';

        $reference      = 'SEG-WTH-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
        $idempotencyKey = 'wth-' . $user->id . '-' . md5($amount . $method . now()->format('YmdHi'));

        // amount_minor stored in withdrawals table (minor units = amount × 100)
        $amountMinor = (int) round($amount * 100);

        try {
            DB::transaction(function () use (
                $user, $amount, $amountMinor, $method, $currency,
                $reference, $idempotencyKey, $request
            ) {
                // ── 1. Lock wallet row ──────────────────────────────────────
                $wallet = DB::table('wallets')
                    ->where('user_id', $user->id)
                    ->lockForUpdate()
                    ->first();

                if (!$wallet) {
                    throw new \RuntimeException('Wallet not found.');
                }

                // ── 2. Check available balance (in minor units) ──
                $currentBalanceMinor = (int) $wallet->balance;

                if ($amountMinor > $currentBalanceMinor) {
                    $symbol = $this->getCurrencySymbol($currency);
                    throw new \RuntimeException(
                        "Insufficient balance. Available: {$symbol}" . number_format($currentBalanceMinor / 100, 2) .
                        ", Requested: {$symbol}" . number_format($amount, 2)
                    );
                }

                // ── 3. Deduct balance (in minor units) ───────────────────────
                DB::table('wallets')
                    ->where('user_id', $user->id)
                    ->update([
                        'balance'    => DB::raw("balance - {$amountMinor}"),
                        'updated_at' => now(),
                    ]);

                $payoutDetails = request()->only([
                    'bank_name', 'account_number', 'account_name', 'sort_code', 'iban',
                    'crypto_network', 'wallet_address',
                    'momo_operator', 'momo_phone',
                    'paypal_email',
                    'ewallet_email', 'ewallet_id',
                    'card_number', 'card_name', 'expiry',
                ]);

                // ── 4a. Upsert payment method record ───────────────────────
                // Build a fingerprint so the same account isn't duplicated
                $pmType        = $method;
                $pmDisplayName = null;
                $pmBankName    = null;
                $pmLastFour    = null;
                $pmToken       = null;

                if ($method === 'bank_transfer' || $method === 'transfer') {
                    $pmBankName    = $payoutDetails['bank_name'] ?? null;
                    $pmDisplayName = ($payoutDetails['account_name'] ?? '') . ' — ' . ($payoutDetails['bank_name'] ?? '');
                    $pmToken       = $payoutDetails['account_number'] ?? null;
                    $pmLastFour    = $pmToken ? substr(preg_replace('/\D/', '', $pmToken), -4) : null;
                } elseif ($method === 'crypto') {
                    $pmDisplayName = ($payoutDetails['crypto_network'] ?? '') . ' Wallet';
                    $pmToken       = $payoutDetails['wallet_address'] ?? null;
                    $pmLastFour    = $pmToken ? substr($pmToken, -4) : null;
                } elseif ($method === 'mobile_money') {
                    $pmDisplayName = ($payoutDetails['momo_operator'] ?? '') . ' — ' . ($payoutDetails['momo_phone'] ?? '');
                    $pmToken       = $payoutDetails['momo_phone'] ?? null;
                    $pmLastFour    = $pmToken ? substr(preg_replace('/\D/', '', $pmToken), -4) : null;
                } elseif ($method === 'paypal') {
                    $pmDisplayName = 'PayPal — ' . ($payoutDetails['paypal_email'] ?? '');
                    $pmToken       = $payoutDetails['paypal_email'] ?? null;
                } elseif (in_array($method, ['skrill', 'neteller', 'ewallet'])) {
                    $pmDisplayName = ucfirst($method) . ' — ' . ($payoutDetails['ewallet_email'] ?? '');
                    $pmToken       = $payoutDetails['ewallet_email'] ?? $payoutDetails['ewallet_id'] ?? null;
                } elseif (in_array($method, ['card', 'credit_card', 'debit_card'])) {
                    $pmDisplayName = ($payoutDetails['card_name'] ?? '') . ' Card';
                    $pmLastFour    = $payoutDetails['card_number']
                        ? substr(preg_replace('/\D/', '', $payoutDetails['card_number']), -4)
                        : null;
                    $pmToken       = $pmLastFour;
                } else {
                    $pmDisplayName = ucwords(str_replace('_', ' ', $method));
                    $pmToken       = null;
                }

                // Find existing payment method or create new one
                $existingPm = DB::table('payment_methods')
                    ->where('user_id', $user->id)
                    ->where('type', $pmType)
                    ->where('token', $pmToken)
                    ->whereNull('deleted_at')
                    ->first();

                if ($existingPm) {
                    $paymentMethodId = $existingPm->id;
                    // Update display name / bank name in case user changed details
                    DB::table('payment_methods')->where('id', $paymentMethodId)->update([
                        'display_name' => $pmDisplayName,
                        'bank_name'    => $pmBankName,
                        'metadata'     => json_encode($payoutDetails),
                        'updated_at'   => now(),
                    ]);
                } else {
                    $paymentMethodId = DB::table('payment_methods')->insertGetId([
                        'user_id'      => $user->id,
                        'type'         => $pmType,
                        'provider'     => 'manual',
                        'token'        => $pmToken,
                        'last_four'    => $pmLastFour,
                        'brand'        => null,
                        'bank_name'    => $pmBankName,
                        'is_default'   => 0,
                        'display_name' => $pmDisplayName,
                        'metadata'     => json_encode($payoutDetails),
                        'region'       => $user->country ? strtoupper(substr($user->country, 0, 2)) : null,
                        'created_at'   => now(),
                        'updated_at'   => now(),
                    ]);
                }

                // ── 4b. Record withdrawal (now with payment_method_id) ─────
                $withdrawalId = DB::table('withdrawals')->insertGetId([
                    'user_id'            => $user->id,
                    'wallet_id'          => $wallet->id,
                    'payment_method_id'  => $paymentMethodId,
                    'reference'          => $reference,
                    'amount_minor'       => $amountMinor,
                    'currency'           => $currency,
                    'fee_minor'          => 0,
                    'status'             => 'completed',
                    'provider'           => 'manual',
                    'provider_reference' => 'instant-' . strtoupper(substr(md5(uniqid()), 0, 12)),
                    'idempotency_key'    => $idempotencyKey,
                    'ip_address'         => request()->ip(),
                    'user_agent'         => request()->userAgent(),
                    'metadata'           => json_encode(array_merge(
                        ['method' => $method, 'source' => 'dashboard'],
                        array_filter($payoutDetails)
                    )),
                    'completed_at'       => now(),
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ]);


                // ── 5. Audit trail ──────────────────────────────────────────
                DB::table('payment_audits')->insert([
                    'auditable_type'   => 'withdrawal',
                    'auditable_id'     => $withdrawalId,
                    'event'            => 'withdrawal_completed',
                    'old_status'       => null,
                    'new_status'       => 'completed',
                    'provider_payload' => json_encode([
                        'amount'    => $amount,
                        'method'    => $method,
                        'reference' => $reference,
                    ]),
                    'ip_address'       => request()->ip(),
                    'user_agent'       => request()->userAgent(),
                    'actor_id'         => $user->id,
                    'created_at'       => now(),
                ]);
            });

            // ── 6. Fetch fresh wallet and return response (major units) ──
            $freshWallet  = DB::table('wallets')->where('user_id', $user->id)->first();
            $newBalance   = (float) (($freshWallet->balance ?? 0) / 100);
            $bonusBalance = (float) (($freshWallet->bonus_balance ?? 0) / 100);

            return response()->json([
                'success'          => true,
                'message'          => 'Withdrawal processed successfully!',
                'balance'          => $newBalance,
                'bonus_balance'    => $bonusBalance,
                'total_balance'    => $newBalance + $bonusBalance,
                'amount_withdrawn' => $amount,
                'reference'        => $reference,
                'method'           => $method,
                'currency_symbol'  => $this->getCurrencySymbol($currency),
            ]);

        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Withdrawal failed', [
                'user_id' => $user->id ?? null,
                'amount'  => $amount ?? null,
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'Withdrawal failed. Please try again.',
            ], 422);
        }
    }

    /**
     * Get current wallet balance (AJAX).
     */
    public function getBalance()
    {
        $user = Auth::user();
        $wallet = DB::table('wallets')->where('user_id', $user->id)->first();

        return response()->json([
            'balance' => ($wallet->balance ?? 0) / 100,
            'bonus_balance' => ($wallet->bonus_balance ?? 0) / 100,
            'total_balance' => (($wallet->balance ?? 0) + ($wallet->bonus_balance ?? 0)) / 100,
            'currency_symbol' => $this->getCurrencySymbol($user->currency ?? 'NGN'),
        ]);
    }

    public function getLiveMatches()
    {
        // Trigger live matches fetch if empty
        if (DB::table('live_matches')->count() === 0) {
            Artisan::call('sports:fetch');
        }

        $dbMatches = DB::table('live_matches')
            ->orderByRaw("status = 'live' DESC")
            ->orderBy('commence_time', 'asc')
            ->get();
        $liveMatches = $dbMatches->map(function ($match) {
            $sportCat = $this->getSportCategory($match->sport_key);
            return [
                'id' => $match->id,
                'sport' => $sportCat,
                'league' => $match->sport_title,
                'teamA' => $match->home_team,
                'teamB' => $match->away_team,
                'oddA' => $match->odds_home ? number_format($match->odds_home, 2) : '1.00',
                'oddX' => $match->odds_draw ? number_format($match->odds_draw, 2) : '-',
                'oddB' => $match->odds_away ? number_format($match->odds_away, 2) : '1.00',
                'state' => '',
                'volume' => '₦' . rand(5, 50) . 'M',
                'status' => $match->status,
                'time' => date('H:i', strtotime($match->commence_time)),
                'date' => date('d M', strtotime($match->commence_time)),
                'prediction' => $this->getRandomPrediction($sportCat, $match->home_team, $match->away_team)
            ];
        });

        return response()->json($liveMatches);
    }

    private function getSportCategory($rawKey)
    {
        $rawKey = strtolower($rawKey);
        $parts = explode('_', $rawKey);
        $base = $parts[0];
        
        $mapping = [
            'soccer' => 'football',
            'football' => 'football',
            'basketball' => 'basketball',
            'tennis' => 'tennis',
            'cricket' => 'cricket',
            'rugby' => 'rugby',
            'baseball' => 'baseball',
            'icehockey' => 'ice-hockey',
            'hockey' => 'ice-hockey',
            'americanfootball' => 'american-football',
            'golf' => 'golf',
            'mma' => 'mma',
            'boxing' => 'boxing',
            'esports' => 'esports',
            'aussierules' => 'aussie-rules',
            'rugbyleague' => 'rugby-league',
            'politics' => 'politics',
            'tabletennis' => 'table-tennis',
            'virtualfootball' => 'virtual-football',
            'efootball' => 'efootball',
            'ebasketball' => 'ebasketball',
            'handball' => 'handball',
            'volleyball' => 'volleyball',
            'darts' => 'darts',
        ];

        if (isset($mapping[$base])) {
            return $mapping[$base];
        }
        
        $prettyName = ucfirst($base);
        $prettyName = preg_replace('/(?<!^)(?=[A-Z])/', ' ', $prettyName);
        return strtolower(str_replace(' ', '-', $prettyName));
    }

    private function getRandomPrediction($sport, $teamA, $teamB)
    {
        $predictions = [
            'football' => ["$teamA Win", "Over 2.5", "Both Score", "Under 3.5", "$teamB Draw No Bet"],
            'basketball' => ["$teamA -4.5", "Over 210.5", "$teamB +6.5", "Under 220.5"],
            'tennis' => ["$teamA to Win Set 1", "Over 21.5 Games", "$teamB Win Match"],
            'cricket' => ["$teamA to Win Match", "Over 310 Runs", "$teamB to Win Match"],
            'esports' => ["$teamA Win Map 1", "Over 2.5 Maps", "$teamB Win Match"],
            'rugby' => ["$teamA Win", "Over 40.5 Points", "$teamB +8.5 Handi"]
        ];

        $list = $predictions[strtolower($sport)] ?? ["$teamA Win"];
        return $list[array_rand($list)];
    }

    private function getCurrencySymbol($currencyCode)
    {
        $symbols = [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'NGN' => '₦',
            'GHS' => 'GH₵',
            'KES' => 'KSh',
            'ZAR' => 'R',
            'CAD' => 'C$',
            'AUD' => 'A$',
            'INR' => '₹',
            'JPY' => '¥',
            'CNY' => '¥',
            'BRL' => 'R$',
            'MXN' => '$',
            'ARS' => '$',
            'RUB' => '₽',
            'TRY' => '₺',
            'SAR' => '﷼',
            'AED' => 'د.إ',
            'CHF' => 'CHF',
            'SGD' => 'S$',
            'NZD' => 'NZ$',
            'EGP' => 'E£',
            'MAD' => 'MAD',
            'UGX' => 'USh',
            'TZS' => 'TSh',
            'ZMW' => 'ZK',
            'RWF' => 'FRw',
            'XAF' => 'FCFA',
            'XOF' => 'CFA',
            'AOA' => 'Kz',
            'MZN' => 'MT',
            'BWP' => 'P',
            'NAD' => 'N$',
            'ZWL' => 'Z$',
            'MWK' => 'MK',
            'MGA' => 'Ar',
            'MUR' => '₨',
            'SCR' => '₨',
            'DZD' => 'د.ج',
            'TND' => 'د.ت',
            'LYD' => 'ل.د',
            'SDG' => 'ج.س.',
            'ETB' => 'Br',
            'SOS' => 'Sh.So.',
            'DJF' => 'Fdj',
            'ERN' => 'Nfk',
        ];

        return $symbols[strtoupper($currencyCode)] ?? $currencyCode;
    }
}
