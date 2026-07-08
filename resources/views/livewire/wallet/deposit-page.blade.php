{{-- ============================================================ --}}
{{-- SEGYRICBET — World-Class Deposit Payment Hub                 --}}
{{-- ============================================================ --}}

@extends('layouts.app')

@section('title', 'Deposit — SEGYRICBET')
@section('meta_description', 'Fund your SEGYRICBET wallet instantly with 20+ payment methods. Cards, Apple Pay, Google Pay, Mobile Money, Crypto, Open Banking and more.')

@php
    $user = auth()->user();
    $wallet = \Illuminate\Support\Facades\DB::table('wallets')->where('user_id', $user->id)->first();
    $balance = $wallet ? $wallet->balance : 0;
    $bonusBalance = $wallet ? ($wallet->bonus_balance ?? 0) : 0;
    $totalBalance = $balance + $bonusBalance;
    $currency = strtoupper($user->currency ?? 'NGN');
    $symbols = [
        // Major
        'USD' => '$', 'EUR' => '€', 'GBP' => '£', 'JPY' => '¥', 'CNY' => '¥',
        'CHF' => 'CHF', 'CAD' => 'C$', 'AUD' => 'A$', 'NZD' => 'NZ$',
        // Europe
        'SEK' => 'kr', 'NOK' => 'kr', 'DKK' => 'kr', 'ISK' => 'kr',
        'PLN' => 'zł', 'CZK' => 'Kč', 'HUF' => 'Ft', 'RON' => 'lei',
        'BGN' => 'лв', 'HRK' => 'kn', 'RSD' => 'din', 'TRY' => '₺',
        // Africa
        'NGN' => '₦', 'GHS' => 'GH₵', 'KES' => 'KSh', 'ZAR' => 'R',
        'UGX' => 'USh', 'TZS' => 'TSh', 'RWF' => 'RF', 'XAF' => 'FCFA',
        'XOF' => 'CFA', 'EGP' => 'E£', 'MAD' => 'MAD',
        // Americas
        'BRL' => 'R$', 'MXN' => 'MX$', 'ARS' => 'AR$', 'CLP' => 'CL$',
        'COP' => 'COL$', 'PEN' => 'S/',
        // Asia
        'INR' => '₹', 'PHP' => '₱', 'THB' => '฿', 'MYR' => 'RM',
        'SGD' => 'S$', 'HKD' => 'HK$', 'KRW' => '₩', 'IDR' => 'Rp',
        'VND' => '₫', 'BDT' => '৳', 'PKR' => '₨', 'LKR' => 'Rs',
        // Middle East
        'AED' => 'د.إ', 'SAR' => '﷼', 'QAR' => 'QR', 'KWD' => 'KD',
        'BHD' => 'BD', 'OMR' => 'OMR', 'ILS' => '₪',
    ];
    $currencySymbol = $symbols[$currency] ?? $currency;

    // Smart quick amounts — config first, then tier-based fallback
    $quickAmounts = config("payments.quick_amounts.{$currency}");
    if (!$quickAmounts) {
        // Tier based on typical exchange rates (amounts in minor units / cents)
        $highValue = ['USD','EUR','GBP','CHF','CAD','AUD','NZD','SGD','KWD','BHD','OMR'];
        $midValue = ['BRL','MXN','PLN','RON','TRY','MYR','AED','SAR','QAR','ILS','HKD','ZAR','PEN','CZK','SEK','NOK','DKK'];
        if (in_array($currency, $highValue)) {
            $quickAmounts = [1000, 2500, 5000, 10000, 25000]; // $10, $25, $50, $100, $250
        } elseif (in_array($currency, $midValue)) {
            $quickAmounts = [5000, 10000, 25000, 50000, 100000]; // ~$50-$1000 equiv
        } else {
            $quickAmounts = [100000, 250000, 500000, 1000000, 2500000]; // high-denomination currencies
        }
    }
    $recentDeposits = \Illuminate\Support\Facades\DB::table('deposits')
        ->where('user_id', $user->id)
        ->orderByDesc('created_at')
        ->limit(5)
        ->get();
@endphp

@push('styles')
<style>
    /* ─── Payment Hub Specific ─── */
    .deposit-hub { max-width: 800px; margin: 0 auto; }

    /* Ripple effect */
    .method-card { position: relative; overflow: hidden; }
    .method-card::after {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at var(--ripple-x, 50%) var(--ripple-y, 50%), rgba(0,255,136,0.12) 0%, transparent 60%);
        opacity: 0;
        transition: opacity 0.4s ease;
        pointer-events: none;
    }
    .method-card:active::after { opacity: 1; transition: opacity 0s; }

    /* Selected glow ring */
    .method-card.selected {
        border-color: #00FF88 !important;
        box-shadow: 0 0 0 3px rgba(0,255,136,0.08), 0 8px 32px rgba(0,255,136,0.06) !important;
    }
    .method-card.selected .card-icon-wrap {
        background: rgba(0,255,136,0.15) !important;
        color: #00FF88 !important;
    }

    /* Recommended glow */
    .rec-card::before {
        content: '';
        position: absolute;
        inset: -1px;
        border-radius: inherit;
        background: linear-gradient(135deg, rgba(0,255,136,0.12), rgba(0,229,255,0.08), transparent);
        z-index: 0;
        pointer-events: none;
    }

    /* Stagger animation */
    .card-stagger {
        opacity: 0;
        animation: cardEnter 0.4s ease-out forwards;
    }
    .card-stagger:nth-child(1) { animation-delay: 0s; }
    .card-stagger:nth-child(2) { animation-delay: 0.05s; }
    .card-stagger:nth-child(3) { animation-delay: 0.06s; }
    .card-stagger:nth-child(4) { animation-delay: 0.1s; }
    .card-stagger:nth-child(5) { animation-delay: 0.14s; }
    .card-stagger:nth-child(6) { animation-delay: 0.18s; }
    .card-stagger:nth-child(7) { animation-delay: 0.22s; }
    .card-stagger:nth-child(8) { animation-delay: 0.26s; }
    .card-stagger:nth-child(9) { animation-delay: 0.3s; }
    .card-stagger:nth-child(10) { animation-delay: 0.34s; }
    .card-stagger:nth-child(11) { animation-delay: 0.38s; }
    .card-stagger:nth-child(12) { animation-delay: 0.42s; }

    @@keyframes cardEnter {
        from { opacity: 0; transform: translateY(14px) scale(0.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* Check mark indicator */
    .check-indicator {
        position: absolute; top: 10px; right: 10px;
        width: 22px; height: 22px; border-radius: 50%;
        background: #00FF88; display: flex; align-items: center; justify-content: center;
        transition: all 0.3s cubic-bezier(0.16,1,0.3,1);
        transform: scale(0); opacity: 0;
    }
    .method-card.selected .check-indicator { transform: scale(1); opacity: 1; }

    /* Speed dot */
    .speed-dot { width: 6px; height: 6px; border-radius: 50%; display: inline-block; flex-shrink: 0; }

    /* Badge pills */
    .badge-pill {
        font-size: 9px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;
        padding: 2px 8px; border-radius: 9999px; white-space: nowrap;
    }
    .badge-recommended { background: rgba(0,255,136,0.1); color: #00FF88; }
    .badge-popular { background: rgba(0,229,255,0.1); color: #00E5FF; }
    .badge-new { background: rgba(139,92,246,0.1); color: #8B5CF6; }
    .badge-fastest { background: rgba(255,215,0,0.1); color: #FFD700; }
    .badge-last-used { background: rgba(236,72,153,0.1); color: #EC4899; }

    /* DW indicator */
    .dw-tag {
        font-size: 9px; font-weight: 700; padding: 1px 5px; border-radius: 4px;
    }
    .dw-active { background: rgba(0,255,136,0.1); color: #00FF88; }
    .dw-inactive { background: rgba(255,51,102,0.06); color: rgba(255,51,102,0.35); }

    /* Shimmer skeleton */
    .skel {
        background: linear-gradient(90deg, #1E293B 25%, rgba(255,255,255,0.04) 50%, #1E293B 75%);
        background-size: 200% 100%;
        animation: skel-shimmer 1.5s infinite;
    }
    @@keyframes skel-shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }

    /* Amount input glow */
    .amount-wrap:focus-within {
        border-color: rgba(0,255,136,0.5) !important;
        box-shadow: 0 0 0 4px rgba(0,255,136,0.06), 0 0 30px rgba(0,255,136,0.04) !important;
    }

    /* Responsive grid */
    .rec-grid { display: grid; grid-template-columns: 1fr; gap: 10px; }
    .all-grid { display: grid; grid-template-columns: 1fr; gap: 10px; }

    @@media (min-width: 480px) {
        .rec-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @@media (min-width: 640px) {
        .rec-grid { grid-template-columns: repeat(3, 1fr); }
        .all-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

@section('content')
<div x-data="depositHub()" x-init="init()" class="min-h-[100dvh] pb-[calc(2.5rem+env(safe-area-inset-bottom))] lg:pb-24">

    {{-- ═══ Page Header ═══ --}}
    <div class="deposit-hub px-4 sm:px-6 pt-4 sm:pt-10 pb-2">
        <div class="flex items-center justify-between mb-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-text-secondary hover:text-accent transition-all text-sm font-semibold group">
                <i class="fas fa-arrow-left text-xs group-hover:-translate-x-1 transition-transform"></i>
                <span class="hidden sm:inline">Dashboard</span>
            </a>
            <a href="{{ route('wallet.history') }}" class="flex items-center gap-2 text-text-secondary hover:text-accent transition-all text-sm font-semibold">
                <i class="fas fa-clock-rotate-left text-xs"></i>
                History
            </a>
        </div>
        <h1 class="font-display text-2xl sm:text-3xl font-black tracking-tight mt-3">
            <span class="gradient-text">Deposit</span> Funds
        </h1>
        <p class="text-text-secondary text-sm mt-1">Fund your wallet instantly with your preferred payment method.</p>
    </div>

    <div class="deposit-hub px-4 sm:px-6">

        {{-- ═══ Balance Card ═══ --}}
        <div class="glass-ultra rounded-2xl p-4 sm:p-6 mb-6 sm:mb-8 relative overflow-hidden">
            <div class="absolute -top-20 -right-20 w-44 h-44 bg-accent/[0.05] rounded-full blur-[80px]"></div>
            <div class="absolute -bottom-16 -left-16 w-56 h-56 bg-cyber-blue/[0.03] rounded-full blur-[100px]"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-text-secondary text-xs font-semibold uppercase tracking-wider">Available Balance</span>
                    <span class="badge-accent text-[10px] font-extrabold px-3 py-1 rounded-full flex items-center gap-1.5">
                        <i class="fas fa-shield-halved text-[8px]"></i> Secured
                    </span>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-text-secondary/60 text-lg font-medium">{{ $currencySymbol }}</span>
                    <span class="text-3xl sm:text-4xl font-black font-mono tracking-tight" x-text="formatNum(balance)">{{ number_format($totalBalance, 2) }}</span>
                </div>
            </div>
        </div>

        {{-- ═══ STEP: AMOUNT + METHODS ═══ --}}
        <div class="amount-step-container" x-show="step === 'amount'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">

            {{-- ─── DESKTOP VIEW ONLY ─── --}}
            <div class="hidden lg:block">
                {{-- Amount Input --}}
                <div class="mb-6 sm:mb-8">
                    <label class="text-xs font-bold uppercase tracking-wider text-text-secondary block mb-2 sm:mb-3">Deposit Amount</label>
                    <div class="glass-premium rounded-2xl p-4 sm:p-6 transition-all duration-300 amount-wrap">
                        <div class="flex items-center justify-center gap-3">
                            <span class="text-xl sm:text-2xl font-bold text-text-secondary/40">{{ $currencySymbol }}</span>
                            <input type="text" class="bg-transparent border-none outline-none text-white font-mono text-3xl sm:text-5xl font-black w-full text-center placeholder:text-surface-light/50" placeholder="0.00" inputmode="decimal"
                                   x-model="amountDisplay" @@input="onAmountInput($event)" autocomplete="off" aria-label="Deposit amount" id="deposit-amount">
                        </div>
                    </div>

                    {{-- Quick Amount Chips --}}
                    <div class="flex gap-2 overflow-x-auto py-3 px-4 -mx-4 sm:px-0 sm:mx-0 no-scrollbar">
                        @foreach($quickAmounts as $qa)
                        <button class="shrink-0 px-4 py-2 rounded-full text-xs font-bold font-mono transition-all duration-200 cursor-pointer hover:-translate-y-0.5"
                                :class="amount === {{ $qa / 100 }} ? 'bg-accent/15 border border-accent text-accent shadow-[0_0_12px_rgba(0,255,136,0.08)]' : 'bg-surface border border-white/6 text-text-secondary hover:border-accent/30 hover:text-white'"
                                @@click="selectQuick({{ $qa / 100 }})" type="button">{{ $currencySymbol }}{{ number_format($qa / 100, 0) }}</button>
                        @endforeach
                    </div>
                </div>

                {{-- ═══ SKELETON LOADING ═══ --}}
                <template x-if="loadingMethods">
                    <div>
                        <div class="flex items-center gap-3 mb-4">
                            <i class="fas fa-sparkles text-accent text-xs"></i>
                            <span class="text-xs font-bold uppercase tracking-wider text-text-secondary">Recommended for You</span>
                            <div class="flex-1 h-px bg-white/6"></div>
                        </div>
                        <div class="rec-grid mb-8">
                            <div class="h-36 rounded-2xl skel"></div>
                            <div class="h-36 rounded-2xl skel" style="animation-delay:0.15s"></div>
                            <div class="h-36 rounded-2xl skel hidden sm:block" style="animation-delay:0.3s"></div>
                        </div>
                        <div class="flex items-center gap-3 mb-4">
                            <span class="text-xs font-bold uppercase tracking-wider text-text-secondary">All Payment Methods</span>
                            <div class="flex-1 h-px bg-white/6"></div>
                        </div>
                        <div class="rec-grid">
                            <div class="h-44 rounded-2xl skel"></div>
                            <div class="h-44 rounded-2xl skel" style="animation-delay:0.15s"></div>
                            <div class="h-44 rounded-2xl skel" style="animation-delay:0.3s"></div>
                        </div>
                    </div>
                </template>

                {{-- ═══ RECOMMENDED SECTION ═══ --}}
                <template x-if="!loadingMethods && recommended.length > 0">
                    <div class="mb-8">
                        <div class="flex items-center gap-3 mb-4">
                            <i class="fas fa-sparkles text-accent text-xs"></i>
                            <span class="text-xs font-bold uppercase tracking-wider text-text-secondary">Recommended for You</span>
                            <div class="flex-1 h-px bg-white/6"></div>
                        </div>
                        <div class="rec-grid">
                            <template x-for="(m, i) in recommended" :key="'rec-'+m.slug">
                                <div class="method-card rec-card glass-premium rounded-xl sm:rounded-2xl p-4 sm:p-5 text-center cursor-pointer transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_16px_48px_rgba(0,255,136,0.06)] card-stagger relative"
                                     :class="selectedMethod === m.slug ? 'selected' : ''"
                                     @@click="selectMethod(m)"
                                     @@pointerdown="setRipple($event)"
                                     x-show="!m.device_check || deviceCapabilities[m.device_check]">
                                    <div class="check-indicator"><i class="fas fa-check text-[10px] text-deep-space"></i></div>
                                    <div class="relative z-10">
                                        <div class="card-icon-wrap w-12 h-12 sm:w-14 sm:h-14 rounded-xl mx-auto mb-2.5 sm:mb-3 flex items-center justify-center bg-surface text-text-secondary transition-all duration-300">
                                            <i :class="m.icon_prefix + ' ' + m.icon" class="text-lg sm:text-xl"></i>
                                        </div>
                                        <div class="text-xs sm:text-sm font-extrabold mb-1" x-text="m.name"></div>
                                        <div class="flex items-center justify-center gap-1.5 text-[10px] sm:text-[11px] mb-1.5 sm:mb-2">
                                            <span class="speed-dot" :style="'background:' + m.speed_color"></span>
                                            <span class="text-text-secondary" x-text="m.speed_label"></span>
                                        </div>
                                        <div class="text-[10px] sm:text-[11px] font-bold" :class="m.fee_is_free ? 'text-accent' : 'text-text-secondary'" x-text="m.fee_is_free ? '✓ Free' : m.fee_label + ' fee'"></div>
                                        <div class="flex gap-1 justify-center mt-1.5 sm:mt-2 flex-wrap">
                                            <template x-for="b in m.badges" :key="b">
                                                <span class="badge-pill" :class="'badge-' + b.replace('_','-')" x-text="badgeLabel(b)"></span>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                {{-- ═══ ALL PAYMENT METHODS ═══ --}}
                <template x-if="!loadingMethods && allMethods.length > 0">
                    <div class="mb-8">
                        <div class="flex items-center gap-3 mb-4">
                            <i class="fas fa-wallet text-text-secondary/40 text-xs"></i>
                            <span class="text-xs font-bold uppercase tracking-wider text-text-secondary">All Payment Methods</span>
                            <div class="flex-1 h-px bg-white/6"></div>
                            <span class="text-[11px] text-text-secondary/40 font-semibold" x-text="visibleCount + ' available'"></span>
                        </div>
                        <div class="all-grid">
                            <template x-for="(m, i) in allMethods" :key="'all-'+m.slug">
                                <div class="method-card glass-subtle rounded-xl sm:rounded-2xl p-4 sm:p-5 cursor-pointer transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_12px_40px_rgba(0,0,0,0.3)] hover:border-white/10 card-stagger relative"
                                     :class="selectedMethod === m.slug ? 'selected' : ''"
                                     @@click="selectMethod(m)"
                                     @@pointerdown="setRipple($event)"
                                     x-show="!m.device_check || deviceCapabilities[m.device_check]">

                                    {{-- Check indicator --}}
                                    <div class="check-indicator"><i class="fas fa-check text-[10px] text-deep-space"></i></div>

                                    {{-- Top Row: Icon + Name + Badges --}}
                                    <div class="flex items-start gap-3 sm:gap-4 mb-2.5 sm:mb-3">
                                        <div class="card-icon-wrap w-10 h-10 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl flex items-center justify-center text-base sm:text-lg shrink-0 bg-surface text-text-secondary transition-all duration-300">
                                            <i :class="m.icon_prefix + ' ' + m.icon"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="text-xs sm:text-sm font-extrabold" x-text="m.name"></span>
                                                <template x-for="b in m.badges" :key="b">
                                                    <span class="badge-pill" :class="'badge-' + b.replace('_','-')" x-text="badgeLabel(b)"></span>
                                                </template>
                                            </div>
                                            <div class="text-[10px] sm:text-[11px] text-text-secondary/50 mt-0.5 leading-relaxed" x-text="m.description"></div>
                                        </div>
                                    </div>

                                    {{-- Info Grid --}}
                                    <div class="grid grid-cols-2 gap-x-2 sm:gap-x-4 gap-y-1.5 sm:gap-y-2 text-[10px] sm:text-[11px] mb-2.5 sm:mb-3">
                                        {{-- Speed --}}
                                        <div class="flex items-center gap-1.5">
                                            <span class="speed-dot" :style="'background:' + m.speed_color"></span>
                                            <span class="text-text-secondary text-[10px] sm:text-[11px]" x-text="m.speed_label"></span>
                                        </div>
                                        {{-- Fee --}}
                                        <div class="flex items-center gap-1.5">
                                            <i class="fas fa-percent text-[8px] text-text-secondary/40"></i>
                                            <span :class="m.fee_is_free ? 'text-accent font-bold' : 'text-text-secondary'" class="text-[10px] sm:text-[11px]" x-text="m.fee_is_free ? 'Free' : m.fee_label + ' fee'"></span>
                                        </div>
                                        {{-- Min --}}
                                        <div class="flex items-center gap-1.5">
                                            <i class="fas fa-arrow-down-short-wide text-[8px] text-text-secondary/40"></i>
                                            <span class="text-text-secondary text-[10px] sm:text-[11px]">Min: <span class="text-white/80 font-semibold" x-text="'{{ $currencySymbol }}' + (m.min_deposit || 5)"></span></span>
                                        </div>
                                        {{-- Max --}}
                                        <div class="flex items-center gap-1.5">
                                            <i class="fas fa-arrow-up-short-wide text-[8px] text-text-secondary/40"></i>
                                            <span class="text-text-secondary text-[10px] sm:text-[11px]">Max: <span class="text-white/80 font-semibold" x-text="'{{ $currencySymbol }}' + Number(m.max_deposit || 50000).toLocaleString()"></span></span>
                                        </div>
                                    </div>

                                    {{-- Bottom Row: D/W + Currencies + Security --}}
                                    <div class="flex flex-wrap items-center justify-between gap-2 pt-2.5 sm:pt-3 border-t border-white/[0.04]">
                                        <div class="flex items-center gap-3">
                                            <div class="flex gap-1">
                                                <span class="dw-tag" :class="m.deposit ? 'dw-active' : 'dw-inactive'"><i class="fas fa-arrow-down text-[7px]"></i> Deposit</span>
                                                <span class="dw-tag" :class="m.withdrawal ? 'dw-active' : 'dw-inactive'"><i class="fas fa-arrow-up text-[7px]"></i> Withdraw</span>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-1.5 text-[9px] sm:text-[10px] text-text-secondary/40">
                                            <i class="fas fa-lock text-[8px]"></i>
                                            <span class="hidden sm:inline" x-text="m.security || 'Secured'"></span>
                                        </div>
                                    </div>

                                    {{-- Currencies --}}
                                    <div class="mt-1.5 sm:mt-2 text-[9px] sm:text-[10px] text-text-secondary/35 flex items-center gap-1.5">
                                        <i class="fas fa-coins text-[8px]"></i>
                                        <span x-text="m.currencies_display || 'Multiple currencies'"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                {{-- Error --}}
                <div x-show="errorMsg" x-transition class="bg-danger/10 border border-danger/20 rounded-xl p-4 text-sm font-semibold text-danger/80 flex items-center gap-3 mb-6">
                    <i class="fas fa-exclamation-circle"></i>
                    <span x-text="errorMsg"></span>
                </div>

                {{-- CTA --}}
                <div class="mt-6">
                    <button class="btn-primary w-full py-4 rounded-2xl text-base font-black uppercase tracking-wider disabled:opacity-30 disabled:cursor-not-allowed disabled:transform-none disabled:shadow-none"
                            :disabled="amount <= 0 || !selectedMethod" @@click="goToReview()" type="button" id="deposit-continue-btn">
                        Continue to Review
                    </button>
                    <p class="text-center text-[10px] text-text-secondary/30 mt-3 flex items-center justify-center gap-2">
                        <i class="fas fa-shield-halved text-[8px]"></i>
                        PCI DSS compliant · 256-bit SSL · Tokenized storage · KYC/AML verified
                    </p>
                </div>

                {{-- Recent Deposits --}}
                @if($recentDeposits->count() > 0)
                <div class="mt-10">
                    <div class="flex items-center gap-3 mb-4">
                        <i class="fas fa-clock text-text-secondary/40 text-xs"></i>
                        <span class="text-xs font-bold uppercase tracking-wider text-text-secondary">Recent Deposits</span>
                        <div class="flex-1 h-px bg-white/6"></div>
                    </div>
                    <div class="glass-subtle rounded-xl divide-y divide-white/[0.03]">
                        @foreach($recentDeposits as $dep)
                        <div class="flex items-center gap-4 px-4 py-3.5">
                            <div class="w-10 h-10 rounded-xl bg-accent/10 flex items-center justify-center shrink-0">
                                <i class="fas fa-arrow-down text-sm text-accent"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-semibold">Deposit</div>
                                <div class="text-xs text-text-secondary/50">{{ \Carbon\Carbon::parse($dep->created_at)->diffForHumans() }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-bold font-mono text-accent">+{{ $currencySymbol }}{{ number_format($dep->amount_minor / 100, 2) }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- ─── MOBILE VIEW ONLY (SPORTYBET STYLE) ─── --}}
            <div class="block lg:hidden">

                {{-- Amount Input Card --}}
                <div class="glass-premium rounded-2xl p-4.5 border border-white/5 mb-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-text-secondary">Amount ({{ $currencySymbol }})</span>
                        <div class="text-[11px] text-text-secondary/60">
                            Balance: <span class="text-white font-mono font-bold" x-text="formatNum(balance)"></span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 bg-surface/40 px-3.5 py-3 rounded-xl border border-white/5 focus-within:border-accent/40 transition-colors">
                        <span class="text-lg font-bold text-text-secondary/40">{{ $currencySymbol }}</span>
                        <input type="text" class="bg-transparent border-none outline-none text-white font-mono text-xl font-bold w-full"
                               placeholder="0.00" inputmode="decimal" x-model="amountDisplay" @@input="onAmountInput($event)">
                    </div>
                </div>

                {{-- Quick Amount Chips --}}
                <div class="flex gap-2 overflow-x-auto py-2.5 px-4 -mx-4 sm:px-0 sm:mx-0 no-scrollbar mb-6">
                    @foreach($quickAmounts as $qa)
                    <button class="shrink-0 px-4 py-2 rounded-xl text-xs font-bold font-mono transition-all duration-200 border border-white/5 bg-surface text-text-secondary"
                            :class="amount === {{ $qa / 100 }} ? 'bg-accent/10 border-accent text-accent shadow-[0_0_12px_rgba(0,255,136,0.06)]' : 'bg-surface border-white/5 text-text-secondary'"
                            @@click="selectQuick({{ $qa / 100 }})" type="button">{{ $currencySymbol }}{{ number_format($qa / 100, 0) }}</button>
                    @endforeach
                </div>

                {{-- ═══ SKELETON LOADING (Mobile) ═══ --}}
                <template x-if="loadingMethods">
                    <div>
                        <div class="flex items-center gap-3 mb-3">
                            <i class="fas fa-sparkles text-accent text-xs"></i>
                            <span class="text-xs font-bold uppercase tracking-wider text-text-secondary">Recommended for You</span>
                            <div class="flex-1 h-px bg-white/6"></div>
                        </div>
                        <div class="space-y-2.5 mb-6">
                            <div class="h-24 rounded-xl skel"></div>
                            <div class="h-24 rounded-xl skel" style="animation-delay:0.15s"></div>
                        </div>
                        <div class="flex items-center gap-3 mb-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-text-secondary">All Payment Methods</span>
                            <div class="flex-1 h-px bg-white/6"></div>
                        </div>
                        <div class="space-y-2.5">
                            <div class="h-28 rounded-xl skel"></div>
                            <div class="h-28 rounded-xl skel" style="animation-delay:0.15s"></div>
                            <div class="h-28 rounded-xl skel" style="animation-delay:0.3s"></div>
                        </div>
                    </div>
                </template>

                {{-- ═══ RECOMMENDED SECTION (Mobile) ═══ --}}
                <template x-if="!loadingMethods && recommended.length > 0">
                    <div class="mb-6">
                        <div class="flex items-center gap-3 mb-3">
                            <i class="fas fa-sparkles text-accent text-xs"></i>
                            <span class="text-xs font-bold uppercase tracking-wider text-text-secondary">Recommended for You</span>
                            <div class="flex-1 h-px bg-white/6"></div>
                        </div>
                        <div class="space-y-2.5">
                            <template x-for="(m, i) in recommended" :key="'mobrec-'+m.slug">
                                <div class="method-card rec-card glass-premium rounded-xl p-4 cursor-pointer transition-all duration-300 active:scale-[0.98] card-stagger relative"
                                     :class="selectedMethod === m.slug ? 'selected' : ''"
                                     @@click="selectMethod(m)"
                                     @@pointerdown="setRipple($event)"
                                     x-show="!m.device_check || deviceCapabilities[m.device_check]">
                                    <div class="check-indicator"><i class="fas fa-check text-[10px] text-deep-space"></i></div>
                                    <div class="relative z-10 flex items-center gap-3.5">
                                        <div class="card-icon-wrap w-12 h-12 rounded-xl flex items-center justify-center bg-surface text-text-secondary transition-all duration-300 shrink-0">
                                            <i :class="m.icon_prefix + ' ' + m.icon" class="text-lg"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="text-sm font-extrabold" x-text="m.name"></span>
                                                <template x-for="b in m.badges" :key="b">
                                                    <span class="badge-pill" :class="'badge-' + b.replace('_','-')" x-text="badgeLabel(b)"></span>
                                                </template>
                                            </div>
                                            <div class="flex items-center gap-3 mt-1.5 text-[10px]">
                                                <span class="flex items-center gap-1">
                                                    <span class="speed-dot" :style="'background:' + m.speed_color"></span>
                                                    <span class="text-text-secondary" x-text="m.speed_label"></span>
                                                </span>
                                                <span :class="m.fee_is_free ? 'text-accent font-bold' : 'text-text-secondary'" x-text="m.fee_is_free ? '✓ Free' : m.fee_label + ' fee'"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                {{-- ═══ ALL PAYMENT METHODS (Mobile) ═══ --}}
                <template x-if="!loadingMethods && allMethods.length > 0">
                    <div class="mb-6">
                        <div class="flex items-center gap-3 mb-3">
                            <i class="fas fa-wallet text-text-secondary/40 text-xs"></i>
                            <span class="text-xs font-bold uppercase tracking-wider text-text-secondary">All Payment Methods</span>
                            <div class="flex-1 h-px bg-white/6"></div>
                            <span class="text-[11px] text-text-secondary/40 font-semibold" x-text="visibleCount + ' available'"></span>
                        </div>
                        <div class="space-y-2.5">
                            <template x-for="(m, i) in allMethods" :key="'moball-'+m.slug">
                                <div class="method-card glass-subtle rounded-xl p-4 cursor-pointer transition-all duration-300 active:scale-[0.98] card-stagger relative"
                                     :class="selectedMethod === m.slug ? 'selected' : ''"
                                     @@click="selectMethod(m)"
                                     @@pointerdown="setRipple($event)"
                                     x-show="!m.device_check || deviceCapabilities[m.device_check]">

                                    {{-- Check indicator --}}
                                    <div class="check-indicator"><i class="fas fa-check text-[10px] text-deep-space"></i></div>

                                    {{-- Top Row: Icon + Name + Badges --}}
                                    <div class="flex items-start gap-3 mb-2.5">
                                        <div class="card-icon-wrap w-10 h-10 rounded-lg flex items-center justify-center text-base shrink-0 bg-surface text-text-secondary transition-all duration-300">
                                            <i :class="m.icon_prefix + ' ' + m.icon"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="text-xs font-extrabold" x-text="m.name"></span>
                                                <template x-for="b in m.badges" :key="b">
                                                    <span class="badge-pill" :class="'badge-' + b.replace('_','-')" x-text="badgeLabel(b)"></span>
                                                </template>
                                            </div>
                                            <div class="text-[10px] text-text-secondary/50 mt-0.5 leading-relaxed" x-text="m.description"></div>
                                        </div>
                                    </div>

                                    {{-- Info Grid --}}
                                    <div class="grid grid-cols-2 gap-x-2 gap-y-1.5 text-[10px] mb-2.5">
                                        {{-- Speed --}}
                                        <div class="flex items-center gap-1.5">
                                            <span class="speed-dot" :style="'background:' + m.speed_color"></span>
                                            <span class="text-text-secondary" x-text="m.speed_label"></span>
                                        </div>
                                        {{-- Fee --}}
                                        <div class="flex items-center gap-1.5">
                                            <i class="fas fa-percent text-[8px] text-text-secondary/40"></i>
                                            <span :class="m.fee_is_free ? 'text-accent font-bold' : 'text-text-secondary'" x-text="m.fee_is_free ? 'Free' : m.fee_label + ' fee'"></span>
                                        </div>
                                        {{-- Min --}}
                                        <div class="flex items-center gap-1.5">
                                            <i class="fas fa-arrow-down-short-wide text-[8px] text-text-secondary/40"></i>
                                            <span class="text-text-secondary">Min: <span class="text-white/80 font-semibold" x-text="'{{ $currencySymbol }}' + (m.min_deposit || 5)"></span></span>
                                        </div>
                                        {{-- Max --}}
                                        <div class="flex items-center gap-1.5">
                                            <i class="fas fa-arrow-up-short-wide text-[8px] text-text-secondary/40"></i>
                                            <span class="text-text-secondary">Max: <span class="text-white/80 font-semibold" x-text="'{{ $currencySymbol }}' + Number(m.max_deposit || 50000).toLocaleString()"></span></span>
                                        </div>
                                    </div>

                                    {{-- Bottom Row: D/W + Security --}}
                                    <div class="flex flex-wrap items-center justify-between gap-2 pt-2.5 border-t border-white/[0.04]">
                                        <div class="flex items-center gap-3">
                                            <div class="flex gap-1">
                                                <span class="dw-tag" :class="m.deposit ? 'dw-active' : 'dw-inactive'"><i class="fas fa-arrow-down text-[7px]"></i> Deposit</span>
                                                <span class="dw-tag" :class="m.withdrawal ? 'dw-active' : 'dw-inactive'"><i class="fas fa-arrow-up text-[7px]"></i> Withdraw</span>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-1.5 text-[9px] text-text-secondary/40">
                                            <i class="fas fa-lock text-[8px]"></i>
                                            <span x-text="m.security || 'Secured'"></span>
                                        </div>
                                    </div>

                                    {{-- Currencies --}}
                                    <div class="mt-1.5 text-[9px] text-text-secondary/35 flex items-center gap-1.5">
                                        <i class="fas fa-coins text-[8px]"></i>
                                        <span x-text="m.currencies_display || 'Multiple currencies'"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                {{-- Error --}}
                <div x-show="errorMsg" x-transition class="bg-danger/10 border border-danger/20 rounded-xl p-4 text-sm font-semibold text-danger/80 flex items-center gap-3 mb-6">
                    <i class="fas fa-exclamation-circle"></i>
                    <span x-text="errorMsg"></span>
                </div>

                {{-- Action Button (Top Up Now) --}}
                <button class="btn-primary w-full py-4 rounded-xl text-sm font-black uppercase tracking-wider disabled:opacity-30 disabled:cursor-not-allowed mb-6 shadow-lg shadow-accent/5"
                        :disabled="amount <= 0 || !selectedMethod" @@click="goToReview()" type="button" id="mobile-top-up-btn">
                    Top Up Now
                </button>

                {{-- Numbered Guidelines --}}
                <div class="space-y-3 text-xs text-text-secondary/80 leading-relaxed border-t border-white/5 pt-5 mb-6">
                    <div class="flex items-start gap-2">
                        <span class="text-accent font-bold">1.</span>
                        <span x-text="'Maximum deposit amount is {{ $currencySymbol }}' + Number(selectedMethodObj?.max_deposit || 50000).toLocaleString()"></span>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="text-accent font-bold">2.</span>
                        <span x-text="'Processing Speed: ' + (selectedMethodObj?.speed_label || '⚡ Instant')"></span>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="text-accent font-bold">3.</span>
                        <span x-text="'Transaction Fee: ' + (selectedMethodObj?.fee_is_free ? '✓ Free' : (selectedMethodObj?.fee_label + ' fee'))"></span>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="text-accent font-bold">4.</span>
                        <span x-text="'Security Standard: ' + (selectedMethodObj?.security || 'Encrypted')"></span>
                    </div>
                </div>

                {{-- Security Compliance Badge --}}
                <p class="text-center text-[9px] text-text-secondary/30 mb-8 flex items-center justify-center gap-1.5">
                    <i class="fas fa-shield-halved text-[8px]"></i>
                    PCI DSS compliant · 256-bit SSL · Tokenized storage
                </p>

                {{-- Recent Deposits --}}
                @if($recentDeposits->count() > 0)
                <div class="mt-8 border-t border-white/5 pt-6">
                    <div class="flex items-center gap-3 mb-4">
                        <i class="fas fa-clock text-text-secondary/40 text-xs"></i>
                        <span class="text-xs font-bold uppercase tracking-wider text-text-secondary">Recent Deposits</span>
                        <div class="flex-1 h-px bg-white/6"></div>
                    </div>
                    <div class="glass-subtle rounded-xl divide-y divide-white/[0.03]">
                        @foreach($recentDeposits as $dep)
                        <div class="flex items-center gap-4 px-4 py-3.5">
                            <div class="w-9 h-9 rounded-lg bg-accent/10 flex items-center justify-center shrink-0">
                                <i class="fas fa-arrow-down text-xs text-accent"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-xs font-semibold">Deposit</div>
                                <div class="text-[10px] text-text-secondary/50">{{ \Carbon\Carbon::parse($dep->created_at)->diffForHumans() }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs font-bold font-mono text-accent">+{{ $currencySymbol }}{{ number_format($dep->amount_minor / 100, 2) }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- ═══ STEP: REVIEW ═══ --}}
        <div x-show="step === 'review'" x-cloak
             x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-6" x-transition:enter-end="opacity-100 translate-x-0">
            <div class="glass-ultra rounded-2xl overflow-hidden">
                <div class="p-6 sm:p-8">
                    <h2 class="font-display text-xl font-extrabold mb-6 flex items-center gap-3">
                        <i class="fas fa-file-invoice text-accent text-lg"></i>
                        Review Deposit
                    </h2>
                    <div class="space-y-0 divide-y divide-white/6">
                        <div class="flex justify-between items-center py-4">
                            <span class="text-sm text-text-secondary">Amount</span>
                            <span class="text-xl font-extrabold font-mono" x-text="'{{ $currencySymbol }}' + formatNum(amount)"></span>
                        </div>
                        <div class="flex justify-between items-center py-4">
                            <span class="text-sm text-text-secondary">Method</span>
                            <span class="text-sm font-bold flex items-center gap-2">
                                <i :class="selectedMethodObj?.icon_prefix + ' ' + selectedMethodObj?.icon" class="text-accent"></i>
                                <span x-text="selectedMethodObj?.name || selectedMethod"></span>
                            </span>
                        </div>
                        <div class="flex justify-between items-center py-4">
                            <span class="text-sm text-text-secondary">Fee</span>
                            <span class="text-sm font-bold" :class="selectedMethodObj?.fee_is_free ? 'text-accent' : ''"
                                  x-text="selectedMethodObj?.fee_is_free ? 'Free' : selectedMethodObj?.fee_label"></span>
                        </div>
                        <div class="flex justify-between items-center py-4">
                            <span class="text-sm text-text-secondary">Processing</span>
                            <span class="text-sm font-bold flex items-center gap-2">
                                <span class="speed-dot" :style="'background:' + (selectedMethodObj?.speed_color || '#00FF88')"></span>
                                <span x-text="selectedMethodObj?.speed_label || 'Instant'"></span>
                            </span>
                        </div>
                        <div class="flex justify-between items-center py-4">
                            <span class="text-sm text-text-secondary">Security</span>
                            <span class="text-sm font-semibold text-text-secondary/60 flex items-center gap-1.5">
                                <i class="fas fa-lock text-[10px] text-accent"></i>
                                <span x-text="selectedMethodObj?.security || 'Encrypted'"></span>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="px-6 sm:px-8 pb-6 sm:pb-8 flex gap-3">
                    <button class="btn-ghost flex-1 py-3.5 rounded-xl text-sm font-semibold" @@click="step = 'amount'" type="button">
                        <i class="fas fa-arrow-left mr-1"></i> Back
                    </button>
                    <button class="btn-primary flex-[2] py-3.5 rounded-xl text-sm font-extrabold uppercase tracking-wider" @@click="confirmDeposit()" :disabled="loading" type="button" id="deposit-confirm-btn">
                        <span x-show="!loading" x-text="'Confirm ' + '{{ $currencySymbol }}' + formatNum(amount)"></span>
                        <span x-show="loading"><i class="fas fa-spinner animate-spin"></i> Processing...</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- ═══ STEP: PROCESSING ═══ --}}
        <div x-show="step === 'processing'" x-cloak class="text-center py-20">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-accent/10 mb-6 animate-glow-pulse">
                <i class="fas fa-spinner animate-spin text-3xl text-accent"></i>
            </div>
            <h3 class="font-display text-xl font-extrabold mb-2">Processing your deposit</h3>
            <p class="text-sm text-text-secondary">This usually takes just a few seconds...</p>
        </div>

        {{-- ═══ STEP: SUCCESS ═══ --}}
        <div x-show="step === 'success'" x-cloak class="text-center py-16 animate-scale-in">
            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-accent/10 mb-6 animate-bounce-subtle">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#00FF88" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12l5 5L19 7"/>
                </svg>
            </div>
            <h3 class="font-display text-2xl font-extrabold mb-2">Deposit Successful!</h3>
            <p class="text-3xl font-black font-mono text-accent mb-1 tracking-tight" x-text="'{{ $currencySymbol }}' + formatNum(amount)"></p>
            <p class="text-sm text-text-secondary mb-1">has been added to your wallet</p>
            <p x-show="reference" class="text-xs text-text-secondary/40 font-mono mt-4" x-text="'Ref: ' + reference"></p>
            <div class="mt-8 flex gap-3 justify-center">
                <a href="{{ route('wallet.history') }}" class="btn-ghost px-6 py-3 rounded-xl text-sm font-semibold">View History</a>
                <button class="btn-primary px-6 py-3 rounded-xl text-sm font-extrabold" @@click="reset()" type="button">New Deposit</button>
            </div>
        </div>

        {{-- ═══ STEP: FAILED ═══ --}}
        <div x-show="step === 'failed'" x-cloak class="text-center py-16">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-danger/10 mb-6">
                <i class="fas fa-xmark text-3xl text-danger"></i>
            </div>
            <h3 class="font-display text-xl font-extrabold mb-2">Deposit Failed</h3>
            <p class="text-sm text-text-secondary max-w-xs mx-auto mb-8" x-text="errorMsg || 'Something went wrong. Please try again.'"></p>
            <button class="btn-primary px-8 py-3.5 rounded-xl text-sm font-extrabold" @@click="step = 'amount'" type="button">Try Again</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function depositHub() {
    return {
        step: 'amount',
        amount: 0,
        amountDisplay: '',
        selectedMethod: '',
        selectedMethodObj: null,
        loading: false,
        loadingMethods: true,
        errorMsg: '',
        reference: '',
        balance: {{ $totalBalance }},
        recommended: [],
        allMethods: [],
        deviceChecks: {},
        deviceCapabilities: { applePay: true, googlePay: true },

        async init() {
            try {
                if (window.ApplePaySession && ApplePaySession.canMakePayments()) {
                    this.deviceCapabilities.applePay = true;
                }
            } catch(e) {}
            try {
                if (window.PaymentRequest) {
                    this.deviceCapabilities.googlePay = true;
                }
            } catch(e) {}

            try {
                const isMobile = window.innerWidth < 768;
                const res = await fetch('{{ route("api.payment-methods") }}?device=' + (isMobile ? 'mobile' : 'desktop'), {
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const ct = res.headers.get('content-type') || '';
                if (!ct.includes('application/json')) throw new Error('Non-JSON');
                const data = await res.json();
                this.recommended = data.recommended || [];
                this.allMethods = data.all || [];
                this.deviceChecks = data.device_checks || {};
            } catch(e) {
                console.error('[Segyric] Payment methods API error:', e);
                this.allMethods = [
                    { slug: 'instant_bank_transfer', name: 'Instant Bank Transfer', description: 'Direct from your bank', icon: 'fa-building-columns', icon_prefix: 'fas', speed: 'instant', speed_label: '⚡ Instant', speed_color: '#00FF88', fee_label: 'Free', fee_is_free: true, deposit: true, withdrawal: true, device_check: null, badges: ['popular'], security: 'Bank-grade', currencies_display: 'NGN, GBP, USD +5', min_deposit: 5, max_deposit: 50000 },
                    { slug: 'card', name: 'Debit / Credit Card', description: 'Visa, Mastercard, Verve, Amex', icon: 'fa-credit-card', icon_prefix: 'fas', speed: 'instant', speed_label: '⚡ Instant', speed_color: '#00FF88', fee_label: '1.5%', fee_is_free: false, deposit: true, withdrawal: true, device_check: null, badges: ['popular'], security: 'PCI DSS · 3D Secure', currencies_display: 'All currencies', min_deposit: 5, max_deposit: 50000 },
                    { slug: 'bank_transfer', name: 'Bank Transfer', description: 'Traditional bank wire transfer', icon: 'fa-building-columns', icon_prefix: 'fas', speed: 'same_day', speed_label: '🏦 Same Day', speed_color: '#60A5FA', fee_label: 'Free', fee_is_free: true, deposit: true, withdrawal: true, device_check: null, badges: [], security: 'Bank-grade · SWIFT', currencies_display: 'All currencies', min_deposit: 10, max_deposit: 500000 },
                    { slug: 'mobile_money', name: 'Mobile Money', description: 'MTN MoMo, M-Pesa, Airtel Money', icon: 'fa-mobile-screen-button', icon_prefix: 'fas', speed: 'instant', speed_label: '⚡ Instant', speed_color: '#00FF88', fee_label: '2%', fee_is_free: false, deposit: true, withdrawal: true, device_check: null, badges: ['popular'], security: 'PIN secured', currencies_display: 'NGN, GHS, KES +9', min_deposit: 1, max_deposit: 25000 },
                    { slug: 'crypto', name: 'Cryptocurrency', description: 'BTC, ETH, USDT, USDC', icon: 'fa-bitcoin-sign', icon_prefix: 'fas', speed: 'minutes', speed_label: '🕒 5-10 min', speed_color: '#F59E0B', fee_label: '1%', fee_is_free: false, deposit: true, withdrawal: true, device_check: null, badges: ['new'], security: 'Blockchain', currencies_display: 'BTC, ETH, USDT +3', min_deposit: 10, max_deposit: 100000 },
                    { slug: 'ussd', name: 'USSD', description: 'Pay via USSD code', icon: 'fa-hashtag', icon_prefix: 'fas', speed: 'minutes', speed_label: '⏳ 1-2 min', speed_color: '#F59E0B', fee_label: 'Free', fee_is_free: true, deposit: true, withdrawal: false, device_check: null, badges: [], security: 'Bank PIN', currencies_display: 'NGN, GHS, KES', min_deposit: 1, max_deposit: 10000 },
                ];
                this.recommended = [this.allMethods[0], this.allMethods[1]];
            } finally {
                this.loadingMethods = false;
                if (this.allMethods.length > 0 && !this.selectedMethod) {
                    const first = this.allMethods.find(m => !m.device_check || this.deviceCapabilities[m.device_check]);
                    if (first) {
                        this.selectMethod(first);
                    }
                }
            }
        },

        get visibleCount() {
            return this.allMethods.filter(m => !m.device_check || this.deviceCapabilities[m.device_check]).length;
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

        selectMethod(m) {
            this.selectedMethod = m.slug;
            this.selectedMethodObj = m;
            this.errorMsg = '';
        },

        setRipple(e) {
            const rect = e.currentTarget.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width * 100).toFixed(0);
            const y = ((e.clientY - rect.top) / rect.height * 100).toFixed(0);
            e.currentTarget.style.setProperty('--ripple-x', x + '%');
            e.currentTarget.style.setProperty('--ripple-y', y + '%');
        },

        badgeLabel(b) {
            const labels = { recommended: '★ Recommended', popular: '♥ Popular', new: '✦ New', fastest: '⚡ Fastest', last_used: '↺ Last Used' };
            return labels[b] || b;
        },

        formatNum(val) {
            return Number(val).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },

        goToReview() {
            if (this.amount <= 0) { this.errorMsg = 'Please enter an amount.'; return; }
            if (this.amount < 1) { this.errorMsg = 'Minimum deposit is {{ $currencySymbol }}1.'; return; }
            if (!this.selectedMethod) { this.errorMsg = 'Please select a payment method.'; return; }
            this.errorMsg = '';
            this.step = 'review';
        },

        async confirmDeposit() {
            this.loading = true;
            this.step = 'processing';
            this.errorMsg = '';
            try {
                const res = await fetch('{{ route("deposit") }}', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ amount: this.amount, method: this.selectedMethod })
                });
                const data = await res.json();
                if (data.success) {
                    this.balance = data.total_balance;
                    this.reference = data.reference || '';
                    this.step = 'success';
                    window.dispatchEvent(new CustomEvent('balance-updated', { detail: { total: data.total_balance } }));
                } else {
                    this.errorMsg = data.message || 'Deposit failed.';
                    this.step = 'failed';
                }
            } catch (err) {
                this.errorMsg = 'Network error. Please check your connection.';
                this.step = 'failed';
            } finally {
                this.loading = false;
            }
        },

        reset() {
            this.step = 'amount';
            this.amount = 0;
            this.amountDisplay = '';
            this.selectedMethod = '';
            this.selectedMethodObj = null;
            this.errorMsg = '';
            this.reference = '';
        }
    };
}
</script>
@endpush
