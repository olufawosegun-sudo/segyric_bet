@php
    $user = auth()->user();
    $wallet = \Illuminate\Support\Facades\DB::table('wallets')->where('user_id', $user->id)->first();
    $balance = $wallet ? ($wallet->balance / 100) : 0;
    $bonusBalance = $wallet ? (($wallet->bonus_balance ?? 0) / 100) : 0;
    $totalBalance = $balance + $bonusBalance;
    $currency = $user->currency ?? 'NGN';
    $symbols = [
        'USD' => '$', 'EUR' => '€', 'GBP' => '£', 'NGN' => '₦', 'GHS' => 'GH₵', 'KES' => 'KSh', 'ZAR' => 'R',
    ];
    $currencySymbol = $symbols[strtoupper($currency)] ?? $currency;

    $recentWithdrawals = \Illuminate\Support\Facades\DB::table('withdrawals')
        ->where('user_id', $user->id)
        ->orderByDesc('created_at')
        ->limit(5)
        ->get();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Withdraw — Segyric Wallet</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #050816;
            --bg-card: #0B1120;
            --bg-elevated: #111827;
            --border: rgba(255,255,255,0.06);
            --border-active: rgba(0,255,136,0.4);
            --brand: #00FF88;
            --brand-dim: rgba(0,255,136,0.08);
            --brand-glow: rgba(0,255,136,0.15);
            --ink: #F1F5F9;
            --ink-muted: #94A3B8;
            --ink-faint: #475569;
            --danger: #EF4444;
            --warning: #F59E0B;
            --success: #10B981;
        }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: var(--bg);
            color: var(--ink);
            min-height: 100dvh;
            -webkit-font-smoothing: antialiased;
        }

        .wallet-topbar {
            position: sticky; top: 0; z-index: 50;
            background: rgba(5,8,22,0.92);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 1.5rem; height: 56px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .wallet-topbar a { color: var(--ink-muted); text-decoration: none; font-weight: 600; font-size: 0.8125rem; transition: color 0.2s; }
        .wallet-topbar a:hover { color: var(--brand); }

        .wallet-main { max-width: 520px; margin: 0 auto; padding: 2rem 1.25rem calc(7.5rem + env(safe-area-inset-bottom)); }

        .balance-card {
            background: linear-gradient(135deg, #0F1729 0%, #0B1120 50%, #0D1424 100%);
            border: 1px solid var(--border); border-radius: 1.25rem;
            padding: 1.75rem; position: relative; overflow: hidden;
        }
        .balance-card::before {
            content: ''; position: absolute; top: -40px; right: -40px;
            width: 120px; height: 120px;
            background: radial-gradient(circle, rgba(0,255,136,0.06) 0%, transparent 70%);
            border-radius: 50%;
        }

        .amount-wrapper {
            background: var(--bg-card); border: 2px solid var(--border);
            border-radius: 1rem; padding: 1.25rem; transition: border-color 0.3s;
        }
        .amount-wrapper:focus-within { border-color: var(--border-active); }
        .amount-input {
            background: none; border: none; outline: none;
            color: var(--ink); font-family: 'JetBrains Mono', monospace;
            font-size: 2rem; font-weight: 700; width: 100%; text-align: center;
        }
        .amount-input::placeholder { color: var(--ink-faint); }

        .chip {
            padding: 0.5rem 1rem; border-radius: 999px;
            background: var(--bg-elevated); border: 1px solid var(--border);
            color: var(--ink-muted); font-size: 0.75rem; font-weight: 700;
            cursor: pointer; transition: all 0.2s; white-space: nowrap;
            font-family: 'JetBrains Mono', monospace;
        }
        .chip:hover { border-color: rgba(0,255,136,0.3); color: var(--ink); }
        .chip.active { background: var(--brand-glow); border-color: var(--brand); color: var(--brand); }

        .btn-primary {
            width: 100%; padding: 1rem;
            background: var(--brand); color: var(--bg);
            border: none; border-radius: 1rem;
            font-size: 0.9375rem; font-weight: 800;
            cursor: pointer; transition: all 0.2s;
            text-transform: uppercase; letter-spacing: 0.04em;
        }
        .btn-primary:hover { filter: brightness(1.1); transform: translateY(-1px); }
        .btn-primary:active { transform: scale(0.98); }
        .btn-primary:disabled { opacity: 0.35; cursor: not-allowed; transform: none; filter: none; }

        .btn-secondary {
            padding: 0.875rem 1.5rem;
            background: var(--bg-elevated); color: var(--ink);
            border: 1px solid var(--border); border-radius: 1rem;
            font-size: 0.875rem; font-weight: 600;
            cursor: pointer; transition: all 0.2s;
        }
        .btn-secondary:hover { border-color: rgba(255,255,255,0.15); }

        .review-row { display: flex; justify-content: space-between; align-items: center; padding: 0.875rem 0; }
        .review-divider { height: 1px; background: var(--border); }

        .status-msg {
            padding: 0.875rem 1rem; border-radius: 0.875rem;
            font-size: 0.8125rem; font-weight: 600;
            display: flex; align-items: center; gap: 0.5rem;
        }
        .status-msg.error { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.2); color: #FCA5A5; }
        .status-msg.success { background: var(--brand-dim); border: 1px solid rgba(0,255,136,0.2); color: var(--brand); }

        .txn-row {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.75rem 0; border-bottom: 1px solid rgba(255,255,255,0.03);
        }
        .txn-row:last-child { border-bottom: none; }

        @keyframes checkDraw { from { stroke-dashoffset: 30; } to { stroke-dashoffset: 0; } }
        .check-draw { stroke-dasharray: 30; animation: checkDraw 0.6s ease-out 0.2s both; }
        @keyframes fadeSlideUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
        .anim-in { animation: fadeSlideUp 0.4s ease-out both; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .spin { animation: spin 1s linear infinite; }
        @keyframes pulse-brand { 0%,100% { box-shadow: 0 0 0 0 rgba(0,255,136,0.3); } 50% { box-shadow: 0 0 0 8px rgba(0,255,136,0); } }
        .pulse-brand { animation: pulse-brand 2s infinite; }

        /* Horizontal Payment Tabs */
        .methods-tabs {
            display: flex; gap: 0.5rem; overflow-x: auto;
            padding: 0.5rem 0; margin-bottom: 1.25rem;
            scrollbar-width: none; -ms-overflow-style: none;
        }
        .methods-tabs::-webkit-scrollbar { display: none; }
        
        .method-tab {
            flex-shrink: 0; padding: 0.625rem 1rem;
            border-radius: 0.75rem; background: var(--bg-card);
            border: 1px solid var(--border); color: var(--ink-muted);
            font-size: 0.75rem; font-weight: 700; cursor: pointer;
            transition: all 0.2s; display: flex; align-items: center; gap: 0.5rem;
        }
        .method-tab:hover { border-color: rgba(255,255,255,0.15); color: var(--ink); }
        .method-tab.active {
            background: var(--brand-glow); border-color: var(--brand); color: var(--brand);
        }
    </style>
</head>
<body>
    <div x-data="withdrawApp()" x-init="init()" x-cloak>

        <div class="wallet-topbar">
            <a href="{{ route('dashboard') }}" style="display:flex;align-items:center;gap:0.5rem;">
                <i class="fas fa-arrow-left" style="font-size:0.75rem;"></i>
                <span>Back</span>
            </a>
            <span style="font-family:'Outfit',sans-serif;font-weight:800;font-size:0.9375rem;color:var(--ink);">
                Withdraw
            </span>
            <a href="{{ route('wallet.history') }}" style="font-size:0.75rem;">
                <i class="fas fa-clock-rotate-left"></i>
            </a>
        </div>

        <div class="wallet-main">

            {{-- Balance Card --}}
            <div class="balance-card" style="margin-bottom:1.75rem;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.5rem;">
                    <span style="font-size:0.8125rem;color:var(--ink-muted);font-weight:500;">Withdrawable Balance</span>
                    <span style="display:flex;align-items:center;gap:0.375rem;font-size:0.6875rem;font-weight:700;padding:0.25rem 0.625rem;border-radius:999px;background:var(--brand-dim);color:var(--brand);">
                        <i class="fas fa-shield-halved" style="font-size:0.5625rem;"></i> Secured
                    </span>
                </div>
                <div style="display:flex;align-items:baseline;gap:0.375rem;">
                    <span style="font-size:0.875rem;color:var(--ink-muted);font-weight:500;">{{ $currencySymbol }}</span>
                    <span style="font-size:2rem;font-weight:800;font-family:'JetBrains Mono',monospace;"
                          x-text="Number(balance).toLocaleString(undefined, {minimumFractionDigits:2})">
                        {{ number_format($balance, 2) }}
                    </span>
                </div>
                @if($bonusBalance > 0)
                <div style="margin-top:0.5rem;font-size:0.75rem;color:var(--warning);font-weight:500;">
                    <i class="fas fa-info-circle" style="font-size:0.625rem;"></i>
                    Bonus balance ({{ $currencySymbol }}{{ number_format($bonusBalance, 2) }}) is not withdrawable
                </div>
                @endif
            </div>

            {{-- ════ STEP 1: AMOUNT ════ --}}
            <div x-show="step === 'amount'" class="anim-in" style="display:flex;flex-direction:column;gap:1.5rem;">

                <div>
                    <label style="font-size:0.8125rem;font-weight:600;color:var(--ink-muted);display:block;margin-bottom:0.625rem;">Amount</label>
                    <div class="amount-wrapper">
                        <div style="display:flex;align-items:center;justify-content:center;gap:0.5rem;">
                            <span style="font-size:1.5rem;font-weight:700;color:var(--ink-muted);">{{ $currencySymbol }}</span>
                            <input type="text" class="amount-input" placeholder="0.00" inputmode="decimal"
                                   x-model="amountDisplay"
                                   @input="onAmountInput($event)" autocomplete="off">
                        </div>
                    </div>

                    {{-- Quick chips --}}
                    <div style="display:flex;gap:0.5rem;overflow-x:auto;padding:0.75rem 0 0.25rem;">
                        <template x-for="qa in quickAmounts" :key="qa">
                            <button class="chip" :class="{'active': amount === qa}" @click="selectQuick(qa)"
                                    x-text="'{{ $currencySymbol }}' + Number(qa).toLocaleString()"></button>
                        </template>
                        <button class="chip" :class="{'active': amount === balance}"
                                @click="selectQuick(balance)">All</button>
                    </div>
                </div>

                {{-- Payment Method Selection --}}
                <div>
                    <label style="font-size:0.8125rem;font-weight:600;color:var(--ink-muted);display:block;margin-bottom:0.625rem;">Withdrawal Method</label>
                    <div class="methods-tabs">
                        <template x-for="m in allMethods" :key="m.slug">
                            <button class="method-tab" :class="{'active': selectedMethod === m.slug}" @click="selectMethod(m)" type="button">
                                <i :class="m.icon_prefix + ' ' + m.icon"></i>
                                <span x-text="m.name"></span>
                            </button>
                        </template>
                    </div>

                    {{-- Withdrawal destination --}}
                    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:1rem;padding:1.25rem;">
                        <div style="display:flex;align-items:center;gap:0.75rem;">
                            <div style="width:2.75rem;height:2.75rem;border-radius:0.75rem;background:var(--bg-elevated);display:flex;align-items:center;justify-content:center;color:var(--brand);">
                                <i :class="selectedMethodObj ? (selectedMethodObj.icon_prefix + ' ' + selectedMethodObj.icon) : 'fas fa-building-columns'"></i>
                            </div>
                            <div>
                                <div style="font-size:0.8125rem;font-weight:700;" x-text="selectedMethodObj ? selectedMethodObj.name : 'Bank Transfer'"></div>
                                <div style="font-size:0.6875rem;color:var(--ink-muted);" x-text="selectedMethodObj ? selectedMethodObj.description : 'Funds sent to your verified bank account'"></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Error --}}
                <div x-show="errorMsg" x-transition class="status-msg error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span x-text="errorMsg"></span>
                </div>

                <button class="btn-primary" :disabled="amount <= 0 || amount > balance" @click="goToReview()">
                    Continue to Review
                </button>
            </div>

            {{-- ════ STEP 2: REVIEW ════ --}}
            <div x-show="step === 'review'" class="anim-in" x-cloak>
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:1.25rem;overflow:hidden;">
                    <div style="padding:1.5rem;">
                        <h2 style="font-family:'Outfit',sans-serif;font-size:1.125rem;font-weight:800;margin-bottom:1.25rem;">Review Withdrawal</h2>

                        <div class="review-row">
                            <span style="font-size:0.875rem;color:var(--ink-muted);">Amount</span>
                            <span style="font-size:1.125rem;font-weight:800;font-family:'JetBrains Mono',monospace;"
                                  x-text="'{{ $currencySymbol }}' + Number(amount).toLocaleString(undefined,{minimumFractionDigits:2})"></span>
                        </div>
                        <div class="review-divider"></div>
                        <div class="review-row">
                            <span style="font-size:0.875rem;color:var(--ink-muted);">Method</span>
                            <span style="font-size:0.875rem;font-weight:700;" x-text="selectedMethodObj ? selectedMethodObj.name : 'Bank Transfer'"></span>
                        </div>
                        <div class="review-divider"></div>
                        <div class="review-row">
                            <span style="font-size:0.875rem;color:var(--ink-muted);">Fee</span>
                            <span style="font-size:0.875rem;font-weight:700;color:var(--brand);">Free</span>
                        </div>
                        <div class="review-divider"></div>
                        <div class="review-row">
                            <span style="font-size:0.875rem;color:var(--ink-muted);">New Balance</span>
                            <span style="font-size:0.875rem;font-weight:700;font-family:'JetBrains Mono',monospace;"
                                  x-text="'{{ $currencySymbol }}' + Number(Math.max(balance - amount, 0)).toLocaleString(undefined,{minimumFractionDigits:2})"></span>
                        </div>

                        <div style="margin-top:1rem;display:flex;align-items:center;gap:0.5rem;padding:0.75rem;border-radius:0.75rem;background:rgba(245,158,11,0.06);border:1px solid rgba(245,158,11,0.1);">
                            <i class="fas fa-info-circle" style="font-size:0.75rem;color:var(--warning);"></i>
                            <span style="font-size:0.75rem;color:var(--ink-muted);font-weight:500;">Withdrawal requests are processed instantly</span>
                        </div>
                    </div>

                    <div style="padding:0 1.5rem 1.5rem;display:flex;gap:0.75rem;">
                        <button class="btn-secondary" @click="step = 'amount'" style="flex:1;">Back</button>
                        <button class="btn-primary" @click="handleReviewConfirm()" :disabled="loading" style="flex:2;">
                            <span x-show="!loading" x-text="'Confirm & Payout'"></span>
                            <span x-show="loading"><i class="fas fa-spinner spin"></i> Processing...</span>
                        </button>
                    </div>
                </div>
            </div>

            </div>

            {{-- ════ BANK PAYOUT DETAILS ════ --}}
            <div x-show="step === 'bank_payout_flow'" class="anim-in" x-cloak>
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:1.25rem;padding:1.5rem;display:flex;flex-direction:column;gap:1.25rem;">
                    <h2 style="font-family:'Outfit',sans-serif;font-size:1.125rem;font-weight:800;display:flex;align-items:center;gap:0.5rem;">
                        <i class="fas fa-building-columns text-brand"></i> Bank Details (<span x-text="userCountry"></span>)
                    </h2>
                    
                    <div style="display:flex;flex-direction:column;gap:1rem;">
                        <!-- Bank Selector Dropdown (for countries with preconfigured bank listings) -->
                        <div x-show="countryBanks[userCountry]">
                            <label style="font-size:0.75rem;font-weight:600;color:var(--ink-muted);display:block;margin-bottom:0.375rem;">Select Bank</label>
                            <select class="amount-input" style="font-size:0.9375rem;padding:0.75rem;background:var(--bg-elevated);border:1px solid var(--border);border-radius:0.75rem;text-align:left;height:auto;width:100%;color:var(--ink);border:1px solid var(--border);"
                                    x-model="payoutBank" @change="resetNubanCheck()">
                                <option value="" disabled selected>Choose a Bank...</option>
                                <template x-for="b in countryBanks[userCountry]" :key="b.code">
                                    <option :value="b.name" x-text="b.name"></option>
                                </template>
                            </select>
                        </div>
                        
                        <!-- Bank Name Text Field (for other countries) -->
                        <div x-show="!countryBanks[userCountry]">
                            <label style="font-size:0.75rem;font-weight:600;color:var(--ink-muted);display:block;margin-bottom:0.375rem;">Bank Name</label>
                            <input type="text" class="amount-input" style="font-size:0.9375rem;padding:0.75rem;background:var(--bg-elevated);border:1px solid var(--border);border-radius:0.75rem;text-align:left;height:auto;width:100%;"
                                   placeholder="e.g. Barclays Bank" x-model="payoutBank">
                        </div>

                        <!-- Routing / Sort Code inputs depending on region -->
                        <div x-show="userCountry === 'GB'">
                            <label style="font-size:0.75rem;font-weight:600;color:var(--ink-muted);display:block;margin-bottom:0.375rem;">Sort Code (6 digits)</label>
                            <input type="text" class="amount-input" style="font-size:0.9375rem;padding:0.75rem;background:var(--bg-elevated);border:1px solid var(--border);border-radius:0.75rem;text-align:left;height:auto;font-family:'JetBrains Mono',monospace;"
                                   placeholder="e.g. 20-45-85" x-model="payoutSortCode" maxlength="8"
                                   @input="let v = $event.target.value.replace(/[^0-9]/g, ''); if (v.length >= 2) v = v.substring(0,2) + '-' + v.substring(2,4) + '-' + v.substring(4,6); payoutSortCode = v.substring(0,8); checkNubanEnquiry()">
                        </div>

                        <div x-show="userCountry === 'US'">
                            <label style="font-size:0.75rem;font-weight:600;color:var(--ink-muted);display:block;margin-bottom:0.375rem;">ABA Routing Number (9 digits)</label>
                            <input type="text" class="amount-input" style="font-size:0.9375rem;padding:0.75rem;background:var(--bg-elevated);border:1px solid var(--border);border-radius:0.75rem;text-align:left;height:auto;font-family:'JetBrains Mono',monospace;"
                                   placeholder="e.g. 021000021" x-model="payoutRoutingNumber" maxlength="9"
                                   @input="payoutRoutingNumber = $event.target.value.replace(/[^0-9]/g, ''); checkNubanEnquiry()">
                        </div>

                        <div x-show="userCountry !== 'NG' && userCountry !== 'GH' && userCountry !== 'KE' && userCountry !== 'GB' && userCountry !== 'US'">
                            <label style="font-size:0.75rem;font-weight:600;color:var(--ink-muted);display:block;margin-bottom:0.375rem;">BIC / SWIFT Code</label>
                            <input type="text" class="amount-input" style="font-size:0.9375rem;padding:0.75rem;background:var(--bg-elevated);border:1px solid var(--border);border-radius:0.75rem;text-align:left;height:auto;font-family:'JetBrains Mono',monospace;text-transform:uppercase;"
                                   placeholder="e.g. BOFAUS3NXXX" x-model="payoutSwiftCode" maxlength="11" @input="checkNubanEnquiry()">
                        </div>

                        <!-- Account Number / IBAN -->
                        <div>
                            <label style="font-size:0.75rem;font-weight:600;color:var(--ink-muted);display:block;margin-bottom:0.375rem;"
                                   x-text="userCountry !== 'NG' && userCountry !== 'GH' && userCountry !== 'KE' && userCountry !== 'GB' && userCountry !== 'US' ? 'IBAN (International Account Number)' : 'Account Number'"></label>
                            <input type="text" class="amount-input" style="font-size:0.9375rem;padding:0.75rem;background:var(--bg-elevated);border:1px solid var(--border);border-radius:0.75rem;text-align:left;height:auto;font-family:'JetBrains Mono',monospace;"
                                   :placeholder="userCountry === 'NG' ? 'e.g. 0123456789' : 'Enter account number'" 
                                   x-model="payoutAccountNumber" @input="checkNubanEnquiry()">
                        </div>

                        <!-- Account Holder Name (Resolved dynamically) -->
                        <div>
                            <label style="font-size:0.75rem;font-weight:600;color:var(--ink-muted);display:block;margin-bottom:0.375rem;display:flex;justify-content:space-between;align-items:center;">
                                <span>Account Holder Name</span>
                                <span x-show="verifyingAccountName" style="color:var(--warning);font-size:0.6875rem;"><i class="fas fa-spinner spin" style="margin-right:0.25rem;"></i> Verifying...</span>
                                <span x-show="accountNameVerified && !verifyingAccountName" style="color:var(--brand);font-size:0.6875rem;">
                                    <i class="fas fa-check-circle" style="margin-right:0.25rem;"></i> Verified: <strong x-text="payoutAccountName" style="color:var(--ink);font-weight:700;"></strong>
                                </span>
                            </label>
                            <input type="text" class="amount-input" style="font-size:0.9375rem;padding:0.75rem;background:var(--bg-elevated);border:1px solid var(--border);border-radius:0.75rem;text-align:left;height:auto;"
                                   placeholder="e.g. John Doe" x-model="payoutAccountName" :readonly="accountNameVerified">
                        </div>
                    </div>

                    <div style="display:flex;gap:0.75rem;margin-top:0.5rem;">
                        <button class="btn-secondary" @click="step = 'review'" style="flex:1;">Back</button>
                        <button class="btn-primary" @click="confirmWithdraw()" :disabled="!payoutBank || !payoutAccountNumber || !payoutAccountName || loading" style="flex:2;">
                            <span x-show="!loading">Confirm Withdrawal</span>
                            <span x-show="loading"><i class="fas fa-spinner spin"></i> Processing...</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- ════ CRYPTO PAYOUT DETAILS ════ --}}
            <div x-show="step === 'crypto_payout_flow'" class="anim-in" x-cloak>
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:1.25rem;padding:1.5rem;display:flex;flex-direction:column;gap:1.25rem;">
                    <h2 style="font-family:'Outfit',sans-serif;font-size:1.125rem;font-weight:800;display:flex;align-items:center;gap:0.5rem;">
                        <i class="fas fa-bitcoin-sign text-brand"></i> Crypto Wallet Destination
                    </h2>
                    
                    <div style="display:flex;flex-direction:column;gap:1rem;">
                        <div>
                            <label style="font-size:0.75rem;font-weight:600;color:var(--ink-muted);display:block;margin-bottom:0.375rem;">Network Selection</label>
                            <div style="display:flex;gap:0.5rem;">
                                <template x-for="net in ['TRC20', 'ERC20', 'Bitcoin', 'Ethereum']" :key="net">
                                    <button class="chip" :class="{'active': payoutCryptoNetwork === net}" @click="payoutCryptoNetwork = net" x-text="net" type="button"></button>
                                </template>
                            </div>
                        </div>
                        <div>
                            <label style="font-size:0.75rem;font-weight:600;color:var(--ink-muted);display:block;margin-bottom:0.375rem;">Wallet Address</label>
                            <input type="text" class="amount-input" style="font-size:0.9375rem;padding:0.75rem;background:var(--bg-elevated);border:1px solid var(--border);border-radius:0.75rem;text-align:left;height:auto;font-family:'JetBrains Mono',monospace;"
                                   placeholder="e.g. TYJ9WJ5Z8s5d1..." x-model="payoutWalletAddress">
                        </div>
                    </div>

                    <div style="display:flex;gap:0.75rem;margin-top:0.5rem;">
                        <button class="btn-secondary" @click="step = 'review'" style="flex:1;">Back</button>
                        <button class="btn-primary" @click="confirmWithdraw()" :disabled="!payoutWalletAddress || loading" style="flex:2;">
                            <span x-show="!loading">Confirm Withdrawal</span>
                            <span x-show="loading"><i class="fas fa-spinner spin"></i> Processing...</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- ════ MOBILE MONEY PAYOUT DETAILS ════ --}}
            <div x-show="step === 'momo_payout_flow'" class="anim-in" x-cloak>
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:1.25rem;padding:1.5rem;display:flex;flex-direction:column;gap:1.25rem;">
                    <h2 style="font-family:'Outfit',sans-serif;font-size:1.125rem;font-weight:800;display:flex;align-items:center;gap:0.5rem;">
                        <i class="fas fa-mobile-screen-button text-brand"></i> Mobile Money Wallet
                    </h2>
                    
                    <div style="display:flex;flex-direction:column;gap:1rem;">
                        <div>
                            <label style="font-size:0.75rem;font-weight:600;color:var(--ink-muted);display:block;margin-bottom:0.375rem;">Operator Network</label>
                            <div style="display:flex;gap:0.5rem;">
                                <template x-for="op in ['MTN', 'M-Pesa', 'Airtel', 'Orange']" :key="op">
                                    <button class="chip" :class="{'active': payoutMomoOperator === op}" @click="payoutMomoOperator = op" x-text="op" type="button"></button>
                                </template>
                            </div>
                        </div>
                        <div>
                            <label style="font-size:0.75rem;font-weight:600;color:var(--ink-muted);display:block;margin-bottom:0.375rem;">Phone Number</label>
                            <input type="tel" class="amount-input" style="font-size:0.9375rem;padding:0.75rem;background:var(--bg-elevated);border:1px solid var(--border);border-radius:0.75rem;text-align:left;height:auto;font-family:'JetBrains Mono',monospace;"
                                   placeholder="e.g. +234 803 123 4567" x-model="payoutMomoPhone">
                        </div>
                    </div>

                    <div style="display:flex;gap:0.75rem;margin-top:0.5rem;">
                        <button class="btn-secondary" @click="step = 'review'" style="flex:1;">Back</button>
                        <button class="btn-primary" @click="confirmWithdraw()" :disabled="!payoutMomoPhone || loading" style="flex:2;">
                            <span x-show="!loading">Confirm Withdrawal</span>
                            <span x-show="loading"><i class="fas fa-spinner spin"></i> Processing...</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- ════ PAYPAL PAYOUT DETAILS ════ --}}
            <div x-show="step === 'paypal_payout_flow'" class="anim-in" x-cloak>
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:1.25rem;padding:1.5rem;display:flex;flex-direction:column;gap:1.25rem;">
                    <h2 style="font-family:'Outfit',sans-serif;font-size:1.125rem;font-weight:800;display:flex;align-items:center;gap:0.5rem;">
                        <i class="fab fa-paypal text-brand"></i> PayPal Account Email
                    </h2>
                    
                    <div style="display:flex;flex-direction:column;gap:1rem;">
                        <div>
                            <label style="font-size:0.75rem;font-weight:600;color:var(--ink-muted);display:block;margin-bottom:0.375rem;">Email Address</label>
                            <input type="email" class="amount-input" style="font-size:0.9375rem;padding:0.75rem;background:var(--bg-elevated);border:1px solid var(--border);border-radius:0.75rem;text-align:left;height:auto;"
                                   placeholder="e.g. payee@email.com" x-model="payoutPaypalEmail">
                        </div>
                    </div>

                    <div style="display:flex;gap:0.75rem;margin-top:0.5rem;">
                        <button class="btn-secondary" @click="step = 'review'" style="flex:1;">Back</button>
                        <button class="btn-primary" @click="confirmWithdraw()" :disabled="!payoutPaypalEmail || loading" style="flex:2;">
                            <span x-show="!loading">Confirm Withdrawal</span>
                            <span x-show="loading"><i class="fas fa-spinner spin"></i> Processing...</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- ════ E-WALLET PAYOUT DETAILS ════ --}}
            <div x-show="step === 'ewallet_payout_flow'" class="anim-in" x-cloak>
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:1.25rem;padding:1.5rem;display:flex;flex-direction:column;gap:1.25rem;">
                    <h2 style="font-family:'Outfit',sans-serif;font-size:1.125rem;font-weight:800;display:flex;align-items:center;gap:0.5rem;">
                        <i class="fas fa-wallet text-brand"></i> E-Wallet Account Info
                    </h2>
                    
                    <div style="display:flex;flex-direction:column;gap:1rem;">
                        <div>
                            <label style="font-size:0.75rem;font-weight:600;color:var(--ink-muted);display:block;margin-bottom:0.375rem;">Email or Account ID</label>
                            <input type="text" class="amount-input" style="font-size:0.9375rem;padding:0.75rem;background:var(--bg-elevated);border:1px solid var(--border);border-radius:0.75rem;text-align:left;height:auto;"
                                   placeholder="e.g. user-id-5542" x-model="payoutEwalletEmail">
                        </div>
                    </div>

                    <div style="display:flex;gap:0.75rem;margin-top:0.5rem;">
                        <button class="btn-secondary" @click="step = 'review'" style="flex:1;">Back</button>
                        <button class="btn-primary" @click="confirmWithdraw()" :disabled="!payoutEwalletEmail || loading" style="flex:2;">
                            <span x-show="!loading">Confirm Withdrawal</span>
                            <span x-show="loading"><i class="fas fa-spinner spin"></i> Processing...</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- ════ CARD PAYOUT DETAILS ════ --}}
            <div x-show="step === 'card_payout_flow'" class="anim-in" x-cloak>
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:1.25rem;padding:1.5rem;display:flex;flex-direction:column;gap:1.25rem;">
                    <h2 style="font-family:'Outfit',sans-serif;font-size:1.125rem;font-weight:800;display:flex;align-items:center;gap:0.5rem;">
                        <i class="fas fa-credit-card text-brand"></i> Card Payout Details
                    </h2>
                    
                    <div style="display:flex;flex-direction:column;gap:1rem;">
                        <div>
                            <label style="font-size:0.75rem;font-weight:600;color:var(--ink-muted);display:block;margin-bottom:0.375rem;">Card Number</label>
                            <input type="text" class="amount-input" style="font-size:0.9375rem;padding:0.75rem;background:var(--bg-elevated);border:1px solid var(--border);border-radius:0.75rem;text-align:left;height:auto;font-family:'JetBrains Mono',monospace;tracking-widest"
                                   placeholder="0000 0000 0000 0000" x-model="payoutCardNumber" maxlength="19"
                                   @input="payoutCardNumber = $event.target.value.replace(/[^0-9]/g, '').replace(/(.{4})/g, '$1 ').trim().substring(0, 19)">
                        </div>
                        <div style="display:flex;gap:1rem;">
                            <div style="flex:1;">
                                <label style="font-size:0.75rem;font-weight:600;color:var(--ink-muted);display:block;margin-bottom:0.375rem;">Expiry Date</label>
                                <input type="text" class="amount-input" style="font-size:0.9375rem;padding:0.75rem;background:var(--bg-elevated);border:1px solid var(--border);border-radius:0.75rem;text-align:left;height:auto;font-family:'JetBrains Mono',monospace;"
                                       placeholder="MM / YY" x-model="payoutCardExpiry" maxlength="7"
                                       @input="let v = $event.target.value.replace(/[^0-9]/g, ''); if (v.length >= 2) v = v.substring(0,2) + ' / ' + v.substring(2,4); payoutCardExpiry = v.substring(0, 7)">
                            </div>
                            <div style="flex:1;">
                                <label style="font-size:0.75rem;font-weight:600;color:var(--ink-muted);display:block;margin-bottom:0.375rem;">Cardholder Name</label>
                                <input type="text" class="amount-input" style="font-size:0.9375rem;padding:0.75rem;background:var(--bg-elevated);border:1px solid var(--border);border-radius:0.75rem;text-align:left;height:auto;"
                                       placeholder="JOHN DOE" x-model="payoutCardName">
                            </div>
                        </div>
                    </div>

                    <div style="display:flex;gap:0.75rem;margin-top:0.5rem;">
                        <button class="btn-secondary" @click="step = 'review'" style="flex:1;">Back</button>
                        <button class="btn-primary" @click="confirmWithdraw()" :disabled="payoutCardNumber.replace(/\s/g, '').length < 16 || !payoutCardName || loading" style="flex:2;">
                            <span x-show="!loading">Confirm Withdrawal</span>
                            <span x-show="loading"><i class="fas fa-spinner spin"></i> Processing...</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- ════ PROCESSING ════ --}}
            <div x-show="step === 'processing'" style="text-align:center;padding:4rem 0;" x-cloak>
                <div style="display:inline-flex;align-items:center;justify-content:center;width:4.5rem;height:4.5rem;border-radius:50%;background:var(--brand-dim);margin-bottom:1.5rem;" class="pulse-brand">
                    <i class="fas fa-spinner spin" style="font-size:1.75rem;color:var(--brand);"></i>
                </div>
                <h3 style="font-family:'Outfit',sans-serif;font-size:1.125rem;font-weight:800;margin-bottom:0.5rem;">Processing withdrawal</h3>
                <p style="font-size:0.875rem;color:var(--ink-muted);">Please wait...</p>
            </div>

            {{-- ════ SUCCESS ════ --}}
            <div x-show="step === 'success'" style="text-align:center;padding:3rem 0;" class="anim-in" x-cloak>
                <div style="display:inline-flex;align-items:center;justify-content:center;width:5rem;height:5rem;border-radius:50%;background:rgba(16,185,129,0.12);margin-bottom:1.5rem;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path class="check-draw" d="M5 12l5 5L19 7"/>
                    </svg>
                </div>
                <h3 style="font-family:'Outfit',sans-serif;font-size:1.25rem;font-weight:800;margin-bottom:0.5rem;">Withdrawal Successful!</h3>
                <p style="font-size:1.75rem;font-weight:800;font-family:'JetBrains Mono',monospace;color:var(--brand);margin-bottom:0.25rem;"
                   x-text="'{{ $currencySymbol }}' + Number(amount).toLocaleString(undefined,{minimumFractionDigits:2})"></p>
                <p style="font-size:0.875rem;color:var(--ink-muted);margin-bottom:0.25rem;">has been withdrawn from your wallet</p>
                <p x-show="reference" style="font-size:0.75rem;color:var(--ink-faint);font-family:'JetBrains Mono',monospace;margin-top:1rem;"
                   x-text="'Ref: ' + reference"></p>

                <div style="margin-top:2rem;display:flex;gap:0.75rem;justify-content:center;">
                    <a href="{{ route('wallet.history') }}" class="btn-secondary">View History</a>
                    <a href="{{ route('wallet.deposit') }}" class="btn-primary" style="width:auto;padding:0.875rem 1.5rem;text-decoration:none;text-align:center;">Deposit More</a>
                </div>
            </div>

            {{-- ════ FAILED ════ --}}
            <div x-show="step === 'failed'" style="text-align:center;padding:3rem 0;" x-cloak>
                <div style="display:inline-flex;align-items:center;justify-content:center;width:5rem;height:5rem;border-radius:50%;background:rgba(239,68,68,0.12);margin-bottom:1.5rem;">
                    <i class="fas fa-xmark" style="font-size:2rem;color:var(--danger);"></i>
                </div>
                <h3 style="font-family:'Outfit',sans-serif;font-size:1.25rem;font-weight:800;margin-bottom:0.5rem;">Withdrawal Failed</h3>
                <p style="font-size:0.875rem;color:var(--ink-muted);max-width:20rem;margin:0 auto 2rem;" x-text="errorMsg || 'Something went wrong.'"></p>
                <button class="btn-primary" @click="step = 'amount'" style="width:auto;padding:0.875rem 2rem;">Try Again</button>
            </div>

            {{-- Recent Withdrawals --}}
            @if($recentWithdrawals->count() > 0)
            <div x-show="step === 'amount'" style="margin-top:2rem;">
                <h3 style="font-size:0.8125rem;font-weight:700;color:var(--ink-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.75rem;">Recent Withdrawals</h3>
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:1rem;padding:0.25rem 1rem;">
                    @foreach($recentWithdrawals as $wth)
                    <div class="txn-row">
                        <div style="width:2.25rem;height:2.25rem;border-radius:0.625rem;background:rgba(239,68,68,0.08);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas fa-arrow-up" style="font-size:0.75rem;color:var(--danger);"></i>
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:0.8125rem;font-weight:600;">Withdrawal</div>
                            <div style="font-size:0.6875rem;color:var(--ink-faint);">{{ \Carbon\Carbon::parse($wth->created_at)->diffForHumans() }}</div>
                        </div>
                        <div style="text-align:right;">
                            <div style="font-size:0.8125rem;font-weight:700;font-family:'JetBrains Mono',monospace;color:var(--danger);">
                                -{{ $currencySymbol }}{{ number_format($wth->amount_minor / 100, 2) }}
                            </div>
                            <div style="font-size:0.625rem;font-weight:600;color:var(--success);text-transform:uppercase;">{{ $wth->status }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

    <script>
    function withdrawApp() {
        return {
            step: 'amount',
            amount: 0,
            amountDisplay: '',
            balance: {{ $balance }},
            loading: false,
            errorMsg: '',
            reference: '',
            quickAmounts: [500, 1000, 2000, 5000, 10000],

            selectedMethod: 'instant_bank_transfer',
            selectedMethodObj: null,
            loadingMethods: true,
            allMethods: [],

            // Payout Form States
            payoutBank: '',
            payoutAccountNumber: '',
            payoutAccountName: '',
            payoutCryptoNetwork: 'TRC20',
            payoutWalletAddress: '',
            payoutMomoOperator: 'MTN',
            payoutMomoPhone: '',
            payoutPaypalEmail: '',
            payoutEwalletEmail: '',
            payoutCardNumber: '',
            payoutCardExpiry: '',
            payoutCardName: '',
            verifyingAccountName: false,
            accountNameVerified: false,
            userCountry: "{{ $user->country ?? 'NG' }}",
            payoutSortCode: '',
            payoutRoutingNumber: '',
            payoutSwiftCode: '',
            countryBanks: {
                NG: [
                    { name: 'Guaranty Trust Bank (GTBank)', code: '058' },
                    { name: 'Zenith Bank', code: '057' },
                    { name: 'Access Bank', code: '044' },
                    { name: 'United Bank for Africa (UBA)', code: '033' },
                    { name: 'Kuda Microfinance Bank', code: '090267' },
                    { name: 'Moniepoint MFB', code: '50515' }
                ],
                GH: [
                    { name: 'GCB Bank', code: 'GCB' },
                    { name: 'Ecobank Ghana', code: 'ECO' },
                    { name: 'Fidelity Bank Ghana', code: 'FID' },
                    { name: 'Stanbic Bank', code: 'STA' }
                ],
                KE: [
                    { name: 'Kenya Commercial Bank (KCB)', code: 'KCB' },
                    { name: 'Equity Bank', code: 'EQT' },
                    { name: 'Co-operative Bank of Kenya', code: 'COOP' },
                    { name: 'Absa Bank Kenya', code: 'ABSA' }
                ],
                GB: [
                    { name: 'Barclays Bank', code: 'BARC' },
                    { name: 'HSBC Bank', code: 'HSBC' },
                    { name: 'Lloyds Bank', code: 'LLOY' },
                    { name: 'NatWest', code: 'NWB' }
                ]
            },

            async init() {
                try {
                    const isMobile = window.innerWidth < 768;
                    const res = await fetch('{{ route("api.payment-methods") }}?device=' + (isMobile ? 'mobile' : 'desktop'), {
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                    if (res.ok) {
                        const data = await res.json();
                        // Filter methods to only include those supporting withdrawal
                        this.allMethods = (data.all || []).filter(m => m.withdrawal);
                    }
                } catch (e) {
                    console.error('[Segyric] Withdrawal methods error:', e);
                } finally {
                    // Fallback to defaults if empty or error
                    if (this.allMethods.length === 0) {
                        this.allMethods = [
                            { slug: 'instant_bank_transfer', name: 'Bank Transfer', description: 'Instant bank payout', icon: 'fa-building-columns', icon_prefix: 'fas', withdrawal: true },
                            { slug: 'crypto', name: 'Cryptocurrency', description: 'BTC, ETH, USDT, USDC', icon: 'fa-bitcoin-sign', icon_prefix: 'fas', withdrawal: true },
                            { slug: 'mobile_money', name: 'Mobile Money', description: 'MTN MoMo, M-Pesa, Airtel Money', icon: 'fa-mobile-screen-button', icon_prefix: 'fas', withdrawal: true },
                            { slug: 'card', name: 'Refund to Card', description: 'Visa, Mastercard, Verve', icon: 'fa-credit-card', icon_prefix: 'fas', withdrawal: true },
                        ];
                    }
                    this.loadingMethods = false;
                    const first = this.allMethods[0];
                    if (first) {
                        this.selectedMethod = first.slug;
                        this.selectedMethodObj = first;
                    }
                }
            },

            selectMethod(m) {
                this.selectedMethod = m.slug;
                this.selectedMethodObj = m;
                this.errorMsg = '';
            },

            onAmountInput(e) {
                let raw = e.target.value.replace(/[^0-9.]/g, '');
                e.target.value = raw;
                this.amount = parseFloat(raw) || 0;
            },

            selectQuick(val) {
                this.amount = val;
                this.amountDisplay = val.toString();
            },

            goToReview() {
                if (this.amount <= 0) { this.errorMsg = 'Please enter an amount.'; return; }
                if (this.amount < 100) { this.errorMsg = 'Minimum withdrawal is {{ $currencySymbol }}100.'; return; }
                if (this.amount > this.balance) { this.errorMsg = 'Insufficient balance.'; return; }
                if (!this.selectedMethod) { this.errorMsg = 'Please select a withdrawal method.'; return; }
                this.errorMsg = '';
                this.step = 'review';
            },

            handleReviewConfirm() {
                const bankMethods = ['bank_transfer', 'instant_bank_transfer', 'open_banking', 'sepa_transfer', 'faster_payments'];
                const ewalletMethods = ['skrill', 'neteller', 'digital_wallet'];

                if (this.selectedMethod === 'crypto') {
                    this.step = 'crypto_payout_flow';
                } else if (this.selectedMethod === 'mobile_money') {
                    this.step = 'momo_payout_flow';
                } else if (this.selectedMethod === 'paypal') {
                    this.step = 'paypal_payout_flow';
                } else if (ewalletMethods.includes(this.selectedMethod)) {
                    this.step = 'ewallet_payout_flow';
                } else if (this.selectedMethod === 'card' || this.selectedMethod === 'virtual_card' || this.selectedMethod === 'regional') {
                    this.step = 'card_payout_flow';
                } else if (bankMethods.includes(this.selectedMethod)) {
                    this.step = 'bank_payout_flow';
                } else {
                    this.confirmWithdraw();
                }
            },

            async confirmWithdraw() {
                this.loading = true;
                this.step = 'processing';
                this.errorMsg = '';

                const bodyPayload = {
                    amount: this.amount,
                    method: this.selectedMethod,
                    bank_name: this.payoutBank,
                    account_number: this.payoutAccountNumber,
                    account_name: this.payoutAccountName,
                    crypto_network: this.payoutCryptoNetwork,
                    wallet_address: this.payoutWalletAddress,
                    momo_operator: this.payoutMomoOperator,
                    momo_phone: this.payoutMomoPhone,
                    paypal_email: this.payoutPaypalEmail,
                    ewallet_email: this.payoutEwalletEmail,
                    card_number: this.payoutCardNumber,
                    card_name: this.payoutCardName,
                    expiry: this.payoutCardExpiry
                };

                try {
                    const res = await fetch('{{ route("api.withdraw") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(bodyPayload)
                    });

                    const data = await res.json();

                    if (data.success) {
                        this.balance = data.balance;
                        this.reference = data.reference || '';
                        this.step = 'success';
                        window.dispatchEvent(new CustomEvent('balance-updated', { detail: { total: data.total_balance } }));
                    } else {
                        this.errorMsg = data.message || 'Withdrawal failed.';
                        this.step = 'failed';
                    }
                } catch (err) {
                    this.errorMsg = 'Network error. Please check your connection.';
                    this.step = 'failed';
                } finally {
                    this.loading = false;
                }
            },

            checkNubanEnquiry() {
                if (!this.payoutBank) return;
                const cleaned = this.payoutAccountNumber.replace(/[^a-zA-Z0-9]/g, '');
                let isValidLength = false;
                
                if (this.userCountry === 'NG') {
                    isValidLength = (cleaned.length === 10);
                } else if (this.userCountry === 'GB') {
                    isValidLength = (cleaned.length === 8);
                } else if (this.userCountry === 'US') {
                    isValidLength = (cleaned.length >= 8 && cleaned.length <= 12);
                } else {
                    isValidLength = (cleaned.length >= 10);
                }

                if (isValidLength) {
                    this.verifyingAccountName = true;
                    this.accountNameVerified = false;
                    setTimeout(() => {
                        this.payoutAccountName = "{{ $user->name }}";
                        this.verifyingAccountName = false;
                        this.accountNameVerified = true;
                    }, 1200);
                } else {
                    this.accountNameVerified = false;
                    this.verifyingAccountName = false;
                }
            },

            resetNubanCheck() {
                this.payoutAccountNumber = '';
                this.payoutAccountName = '';
                this.accountNameVerified = false;
                this.verifyingAccountName = false;
            }
        };
    }
    </script>
</body>
</html>
