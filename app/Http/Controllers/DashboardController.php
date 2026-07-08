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
        $totalBalance = $wallet ? ($wallet->balance + $wallet->bonus_balance) : 0;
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
            'amount' => 'required|numeric|min:100|max:10000000',
            'method' => 'required|string|in:' . implode(',', $methodKeys),
        ]);

        $user = Auth::user();
        $amount = (float) $request->input('amount');
        $method = $request->input('method');
        $currency = $user->currency ?? 'NGN';

        // Resolve provider dynamically based on method type and user region
        $providerSlug = 'fake';
        $methodTypeSlug = $method === 'transfer' ? 'bank_transfer' : $method;
        $type = \App\Enums\PaymentMethodType::tryFrom($methodTypeSlug);
        if ($type) {
            $providers = config('payments.providers', []);
            foreach ($providers as $key => $config) {
                if (isset($config['enabled']) && !$config['enabled']) {
                    continue;
                }
                $supports = $config['supports'] ?? [];
                if (in_array('*', $supports) || in_array($type->value, $supports)) {
                    $regions = $config['regions'] ?? [];
                    if (in_array('*', $regions) || in_array(strtoupper($user->country ?? 'NG'), $regions)) {
                        $providerSlug = $key;
                        break;
                    }
                }
            }
        }

        // Generate unique reference
        $reference = 'SEG-DEP-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
        $idempotencyKey = 'dep-' . $user->id . '-' . md5($amount . $method . now()->format('YmdHi'));

        try {
            DB::beginTransaction();

            // Get or create wallet
            $wallet = DB::table('wallets')->where('user_id', $user->id)->first();

            if (!$wallet) {
                $walletId = DB::table('wallets')->insertGetId([
                    'user_id' => $user->id,
                    'balance' => $amount,
                    'bonus_balance' => 0,
                    'currency' => $currency,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $newBalance = $amount;
                $bonusBalance = 0;
            } else {
                $walletId = $wallet->id;
                DB::table('wallets')
                    ->where('user_id', $user->id)
                    ->increment('balance', $amount, ['updated_at' => now()]);

                $newBalance = $wallet->balance + $amount;
                $bonusBalance = $wallet->bonus_balance ?? 0;
            }

            $totalBalance = $newBalance + $bonusBalance;

            // Record deposit in the deposits table
            $depositId = DB::table('deposits')->insertGetId([
                'user_id' => $user->id,
                'wallet_id' => $walletId,
                'payment_method_id' => null,
                'reference' => $reference,
                'amount_minor' => (int) ($amount * 100),
                'currency' => $currency,
                'fee_minor' => 0,
                'bonus_minor' => 0,
                'status' => 'completed',
                'provider' => $providerSlug,
                'provider_reference' => 'instant-' . strtoupper(substr(md5(uniqid()), 0, 12)),
                'idempotency_key' => $idempotencyKey,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'metadata' => json_encode([
                    'method' => $method,
                    'source' => 'dashboard',
                    'device' => $request->header('User-Agent'),
                ]),
                'completed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Record in audit trail (append-only)
            DB::table('payment_audits')->insert([
                'auditable_type' => 'deposit',
                'auditable_id' => $depositId,
                'event' => 'deposit_completed',
                'old_status' => null,
                'new_status' => 'completed',
                'provider_payload' => json_encode([
                    'amount' => $amount,
                    'method' => $method,
                    'reference' => $reference,
                ]),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'actor_id' => $user->id,
                'created_at' => now(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Deposit successful!',
                'balance' => $newBalance,
                'bonus_balance' => $bonusBalance,
                'total_balance' => $totalBalance,
                'amount_deposited' => $amount,
                'reference' => $reference,
                'method' => $method,
                'currency_symbol' => $this->getCurrencySymbol($currency),
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Deposit failed. Please try again.',
            ], 500);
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
            'amount' => 'required|numeric|min:100|max:10000000',
            'method' => 'required|string|in:' . implode(',', $methodKeys),
        ]);

        $user = Auth::user();
        $amount = (float) $request->input('amount');
        $method = $request->input('method');
        $currency = $user->currency ?? 'NGN';

        $reference = 'SEG-WTH-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
        $idempotencyKey = 'wth-' . $user->id . '-' . md5($amount . $method . now()->format('YmdHi'));

        try {
            DB::beginTransaction();

            $wallet = DB::table('wallets')->where('user_id', $user->id)->lockForUpdate()->first();

            if (!$wallet || $wallet->balance < $amount) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient wallet balance.',
                ], 422);
            }

            // Deduct balance
            DB::table('wallets')
                ->where('user_id', $user->id)
                ->decrement('balance', $amount, ['updated_at' => now()]);

            $newBalance = $wallet->balance - $amount;
            $totalBalance = $newBalance + ($wallet->bonus_balance ?? 0);

            // Record withdrawal in the withdrawals table
            $withdrawalId = DB::table('withdrawals')->insertGetId([
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'payment_method_id' => null,
                'reference' => $reference,
                'amount_minor' => (int) ($amount * 100),
                'currency' => $currency,
                'fee_minor' => 0,
                'status' => 'completed',
                'provider' => 'fake',
                'provider_reference' => 'instant-' . strtoupper(substr(md5(uniqid()), 0, 12)),
                'idempotency_key' => $idempotencyKey,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'metadata' => json_encode([
                    'method' => $method,
                    'source' => 'dashboard',
                ]),
                'completed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Audit trail
            DB::table('payment_audits')->insert([
                'auditable_type' => 'withdrawal',
                'auditable_id' => $withdrawalId,
                'event' => 'withdrawal_completed',
                'old_status' => null,
                'new_status' => 'completed',
                'provider_payload' => json_encode([
                    'amount' => $amount,
                    'method' => $method,
                    'reference' => $reference,
                ]),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'actor_id' => $user->id,
                'created_at' => now(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Withdrawal processed successfully!',
                'balance' => $newBalance,
                'bonus_balance' => $wallet->bonus_balance ?? 0,
                'total_balance' => $totalBalance,
                'amount_withdrawn' => $amount,
                'reference' => $reference,
                'method' => $method,
                'currency_symbol' => $this->getCurrencySymbol($currency),
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Withdrawal failed. Please try again.',
            ], 500);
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
            'balance' => $wallet->balance ?? 0,
            'bonus_balance' => $wallet->bonus_balance ?? 0,
            'total_balance' => ($wallet->balance ?? 0) + ($wallet->bonus_balance ?? 0),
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
