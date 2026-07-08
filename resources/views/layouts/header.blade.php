@php
    $headerUser = auth()->user();
    $headerBalance = 0;
    $headerSymbol = '₦';
    if ($headerUser) {
        $wallet = \Illuminate\Support\Facades\DB::table('wallets')->where('user_id', $headerUser->id)->first();
        $headerBalance = $wallet ? ($wallet->balance + $wallet->bonus_balance) : 0;
        $symbols = [
            'USD' => '$', 'EUR' => '€', 'GBP' => '£', 'NGN' => '₦', 'GHS' => 'GH₵', 'KES' => 'KSh', 'ZAR' => 'R',
            'UGX' => 'USh', 'TZS' => 'TSh', 'RWF' => 'RF', 'MWK' => 'MK', 'ZMW' => 'ZK', 'XOF' => 'CFA', 'XAF' => 'FCFA',
            'AOA' => 'Kz', 'MZN' => 'MT', 'BWP' => 'P', 'NAD' => 'N$', 'ZWL' => 'Z$', 'MWK' => 'MK',
            'MGA' => 'Ar', 'MUR' => '₨', 'SCR' => '₨', 'DZD' => 'د.ج', 'TND' => 'د.ت', 'LYD' => 'ل.د',
            'SDG' => 'ج.س.', 'ETB' => 'Br', 'SOS' => 'Sh.So.', 'DJF' => 'Fdj', 'ERN' => 'Nfk',
        ];
        $headerSymbol = $symbols[strtoupper($headerUser->currency)] ?? $headerUser->currency;

        $vipLevel = 'Bronze';
        if ($headerBalance >= 10000) {
            $vipLevel = 'Gold VIP';
        } elseif ($headerBalance >= 5000) {
            $vipLevel = 'Silver VIP';
        }
    } else {
        $headerSymbol = '$';
        $headerBalance = 0;
        $vipLevel = 'Bronze';
    }

    // Retrieve active sports for the mobile sidebar drawer
    $sidebarLiveMatches = \Illuminate\Support\Facades\DB::table('live_matches')->get();
    $sportsGroups = [];
    foreach ($sidebarLiveMatches as $match) {
        // Simple Meta extraction
        $sportKeyRaw = strtolower($match->sport_key);
        $parts = explode('_', $sportKeyRaw);
        $base = $parts[0];
        $emoji = '🏆';
        $prettyName = ucfirst($base);
        if ($base === 'soccer' || $base === 'football') { $emoji = '⚽'; $prettyName = 'Football'; }
        elseif ($base === 'basketball') { $emoji = '🏀'; $prettyName = 'Basketball'; }
        elseif ($base === 'tennis') { $emoji = '🎾'; $prettyName = 'Tennis'; }
        elseif ($base === 'tabletennis') { $emoji = '🏓'; $prettyName = 'Table Tennis'; }
        
        $sportKey = strtolower(str_replace(' ', '-', $prettyName));
        if (!isset($sportsGroups[$sportKey])) {
            $sportsGroups[$sportKey] = [
                'name' => $prettyName,
                'key' => $sportKey,
                'emoji' => $emoji,
                'count' => 0
            ];
        }
        $sportsGroups[$sportKey]['count']++;
    }
    if (empty($sportsGroups)) {
        $sportsGroups = [
            'football' => ['name' => 'Football', 'key' => 'football', 'emoji' => '⚽', 'count' => 0],
            'basketball' => ['name' => 'Basketball', 'key' => 'basketball', 'emoji' => '🏀', 'count' => 0],
            'tennis' => ['name' => 'Tennis', 'key' => 'tennis', 'emoji' => '🎾', 'count' => 0]
        ];
    }
@endphp

{{-- Alpine Scope Wrapper: overlay + header + spacer share one x-data scope --}}
<div
    x-data="{
        profileOpen: false,
        notificationsOpen: false,
        timezoneOpen: false,
        activeMegaMenu: null,
        currentTimezone: 'GMT-07:00',
        timezoneOffset: -7,
        timeStr: '',
        isScrolled: false,
        headerBalance: {{ $headerBalance }},
        searchOpen: false,
        activeSearch: '',
        showBalance: true,
        balanceRefreshing: false,
        onlineUsers: 2541092,
        liveEvents: 19042,
        wonToday: 5802148203,
        jackpotValue: 245804221,
        mobileMenuOpen: false,

        toggleBalance() {
            this.showBalance = !this.showBalance;
        },

        refreshBalance() {
            this.balanceRefreshing = true;
            setTimeout(() => {
                this.balanceRefreshing = false;
            }, 1000);
        },

        filterSport(sportKey) {
            if (window.location.pathname.includes('/dashboard')) {
                window.dispatchEvent(new CustomEvent('change-sport-filter', { detail: { sport: sportKey, status: 'all' } }));
            } else {
                window.location.href = '{{ route("dashboard") }}?sport=' + sportKey;
            }
        },

        init() {
            // Live stats updates
            setInterval(() => {
                this.onlineUsers += Math.floor(Math.random() * 14) - 7;
                this.liveEvents += Math.floor(Math.random() * 4) - 2;
                this.wonToday += Math.floor(Math.random() * 15000);
                this.jackpotValue += Math.floor(Math.random() * 4) + 1;
            }, 3000);

            // Clock timezone conversion
            this.updateTime();
            setInterval(() => this.updateTime(), 1000);
        },

        updateTime() {
            const utc = new Date().getTime() + new Date().getTimezoneOffset() * 60000;
            const converted = new Date(utc + (3600000 * this.timezoneOffset));
            this.timeStr = converted.toLocaleTimeString('en-US', { 
                hour12: false, 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit' 
            }) + ' ' + this.currentTimezone;
        },

        selectTimezone(offset, label) {
            this.timezoneOffset = offset;
            this.currentTimezone = label;
            this.updateTime();
            this.timezoneOpen = false;
        }
    }"
    @scroll.window="isScrolled = (window.pageYOffset > 10)"
    @balance-updated.window="headerBalance = $event.detail.total"
    @keydown.escape.window="activeMegaMenu = null; profileOpen = false; notificationsOpen = false; timezoneOpen = false; searchOpen = false; mobileMenuOpen = false"
    id="headerScope"
>

<header
    :class="isScrolled
        ? 'bg-[#050816]/98 border-b border-white/[0.08] shadow-[0_4px_30px_rgba(0,0,0,0.5)]'
        : 'bg-[#050816]/80 backdrop-blur-xl border-b border-white/[0.03] shadow-lg'"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 flex flex-col justify-center"
    id="mainHeader"
>

    {{-- ==================== DESKTOP TWO-ROW LAYOUT (Replicates SportyBet Layout exactly) ==================== --}}
    <div x-show="!isScrolled" x-transition.opacity.duration.200ms class="hidden lg:flex w-full flex-col select-none">
        
        {{-- ROW 1: BRAND LOGO & USER FINTECH AREA (Height: 56px) --}}
        <div class="w-full h-14 flex items-center justify-between px-8 max-w-[1600px] mx-auto border-b border-white/[0.03]">
            
            {{-- Row 1 Left: Brand Logo, Flag Selector, Settings Cog --}}
            <div class="flex items-center gap-5">
                <a href="{{ url('/') }}" class="flex items-center gap-2 group" aria-label="SEGYRICBET Home">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-accent via-cyber-blue to-electric-purple flex items-center justify-center shadow-lg shadow-accent/20 group-hover:scale-105 transition-all">
                        <span class="text-[#050816] font-display font-black text-base">S</span>
                    </div>
                    <span class="text-base font-display font-black tracking-tight text-white select-none">SEGYRIC<span class="text-accent">BET</span></span>
                </a>

                {{-- Country flag selector dropdown --}}
                <div x-data="{ open: false }" @click.away="open = false" class="relative">
                    <button @click="open = !open" class="flex items-center gap-1.5 px-2.5 py-1 rounded bg-white/[0.03] border border-white/[0.06] text-[10px] font-bold text-text-secondary hover:text-white transition-colors focus:outline-none">
                        <span>🇳🇬 Nigeria</span>
                        <i class="fas fa-chevron-down text-[5px] opacity-60"></i>
                    </button>
                    <div x-show="open" class="absolute left-0 mt-1 w-32 header-dropdown-card rounded-lg py-1 z-50 text-[10px]" x-cloak>
                        <a href="#" @click.prevent="open = false" class="block px-3 py-1.5 hover:bg-accent/5 hover:text-accent">🇳🇬 Nigeria</a>
                        <a href="#" @click.prevent="open = false" class="block px-3 py-1.5 hover:bg-accent/5 hover:text-accent">🇬🇭 Ghana</a>
                        <a href="#" @click.prevent="open = false" class="block px-3 py-1.5 hover:bg-accent/5 hover:text-accent">🇰🇪 Kenya</a>
                    </div>
                </div>

                {{-- Settings cog dropdown --}}
                <div x-data="{ open: false }" @click.away="open = false" class="relative">
                    <button @click="open = !open" class="flex items-center gap-1 px-2 py-1 text-text-secondary hover:text-white transition-colors focus:outline-none">
                        <i class="fas fa-cog text-xs"></i>
                        <i class="fas fa-chevron-down text-[5px] opacity-60"></i>
                    </button>
                    <div x-show="open" class="absolute left-0 mt-1 w-36 header-dropdown-card rounded-lg py-1 z-50 text-[10px]" x-cloak>
                        <div class="px-3 py-1 border-b border-white/[0.04] text-[8px] font-bold uppercase text-text-secondary tracking-widest">Odds Format</div>
                        <a href="#" @click.prevent="open = false" class="block px-3 py-1.5 hover:bg-accent/5 hover:text-accent flex justify-between"><span>Decimal</span><span class="opacity-60">1.85</span></a>
                        <a href="#" @click.prevent="open = false" class="block px-3 py-1.5 hover:bg-accent/5 hover:text-accent flex justify-between"><span>Fraction</span><span class="opacity-60">5/6</span></a>
                    </div>
                </div>
            </div>

            {{-- Row 1 Right: User Area (Balance, Deposit, Bet History, My Account) --}}
            <div class="flex items-center gap-3 text-white text-xs font-bold">
                @auth
                {{-- Wallet balance block (blue backdrop exactly like sporty reference image) --}}
                <div class="flex items-center gap-2 px-3 py-1 rounded bg-[#1b2b6c]/90 border border-[#2a44b3]/30 text-white shadow-inner">
                    <span class="font-mono font-black tracking-wide">
                        {{ $headerSymbol }}<span x-show="showBalance" x-text="Number(headerBalance).toLocaleString(undefined, {minimumFractionDigits: 2})"></span><span x-show="!showBalance" x-cloak>******</span>
                    </span>
                    <button @click="toggleBalance()" class="text-white/70 hover:text-white text-[9px] focus:outline-none">
                        <i class="fas" :class="showBalance ? 'fa-eye' : 'fa-eye-slash'"></i>
                    </button>
                    <button @click="refreshBalance()" class="text-white/70 hover:text-white text-[9px] focus:outline-none">
                        <i class="fas fa-rotate-right" :class="balanceRefreshing ? 'animate-spin' : ''"></i>
                    </button>
                </div>

                {{-- Vertical Dividers matching Sporty --}}
                <span class="text-white/20 select-none">|</span>
                
                {{-- Deposit --}}
                <a href="{{ route('wallet.deposit') }}" class="px-2.5 py-1 hover:text-accent hover:underline transition-colors text-white uppercase text-[11px] font-black">
                    Deposit
                </a>

                <span class="text-white/20 select-none">|</span>

                {{-- Bet History --}}
                <a href="{{ url('/dashboard') }}" class="px-2.5 py-1 hover:text-accent hover:underline transition-colors text-white uppercase text-[11px] font-black">
                    Bet History
                </a>

                <span class="text-white/20 select-none">|</span>

                {{-- My Account Dropdown Trigger --}}
                <div class="relative">
                    <button
                        @click="profileOpen = !profileOpen"
                        @click.away="profileOpen = false"
                        class="flex items-center gap-1.5 px-2 py-1 text-white hover:text-accent focus:outline-none uppercase text-[11px] font-black"
                    >
                        <span>My Account</span>
                        <i class="fas fa-chevron-down text-[6px]"></i>
                    </button>

                    {{-- Profile drop panel --}}
                    @include('layouts.profile-dropdown')
                </div>
                @else
                {{-- Guest Controls: Inline Login Form --}}
                <form method="POST" action="{{ route('login.submit') }}" class="flex items-center gap-2">
                    @csrf
                    <input
                        type="text"
                        name="login_input"
                        placeholder="User / Email / Mobile"
                        required
                        class="w-28 h-7 bg-white/5 border border-white/10 rounded px-2 text-[10px] text-white placeholder-white/30 focus:outline-none focus:border-accent/40 transition-colors"
                    >
                    <input
                        type="password"
                        name="password"
                        placeholder="Password"
                        required
                        class="w-28 h-7 bg-white/5 border border-white/10 rounded px-2 text-[10px] text-white placeholder-white/30 focus:outline-none focus:border-accent/40 transition-colors"
                    >
                    <button type="submit" class="h-7 px-3 bg-accent text-deep-space font-black uppercase text-[10px] rounded transition-all hover:bg-accent-dark active:scale-95 shadow-md shadow-accent/10">
                        Login
                    </button>
                </form>
                <a href="{{ route('signup') }}" class="h-7 px-3 flex items-center justify-center bg-transparent border border-white/20 hover:border-white/40 text-white font-bold text-[10px] rounded transition-all active:scale-95">
                    Register
                </a>
                @endauth
            </div>

        </div>

        {{-- ROW 2: PRIMARY NAVIGATION BAR & TIMEZONE SWITCHER (Height: 40px) --}}
        <div class="w-full h-10 bg-[#0F172A]/40 border-b border-white/[0.04]">
            <div class="w-full max-w-[1600px] h-full mx-auto px-8 flex items-center justify-between">
                
                {{-- Row 2 Left: Links --}}
                <div class="flex items-center gap-1.5 h-full">
                    {{-- Sports (Active Slanted Tab matching the reference image brand theme: neon green background, navy text) --}}
                    <div class="relative h-full flex items-center px-1">
                        <a href="{{ url('/dashboard') }}" class="relative z-10 px-5 py-1.5 bg-accent text-[#050816] text-[11px] font-black uppercase tracking-wider rounded-sm transform skew-x-[-12deg] flex items-center justify-center shadow-md shadow-accent/15">
                            <span class="transform skew-x-[12deg]">Sports</span>
                        </a>
                    </div>

                    {{-- Games --}}
                    <a href="{{ url('/') }}#casino" class="px-2.5 py-1 text-[11.5px] font-bold text-text-secondary hover:text-white transition-colors uppercase">
                        Games
                    </a>

                    {{-- Live Betting --}}
                    <a href="{{ url('/dashboard') }}" class="px-2.5 py-1 text-[11.5px] font-bold text-text-secondary hover:text-white transition-colors uppercase">
                        Live Betting
                    </a>

                    {{-- Virtuals --}}
                    <a href="{{ url('/dashboard') }}?sport=virtuals" class="px-2.5 py-1 text-[11.5px] font-bold text-text-secondary hover:text-white transition-colors uppercase">
                        Scheduled Virtuals
                    </a>

                    {{-- Jackpot --}}
                    <a href="{{ url('/') }}#promos" class="px-2.5 py-1 text-[11.5px] font-black text-[#fff000] hover:text-yellow-200 transition-colors uppercase">
                        Jackpot
                    </a>

                    {{-- Livescore --}}
                    <a href="{{ url('/dashboard') }}" class="px-2.5 py-1 text-[11.5px] font-bold text-text-secondary hover:text-white transition-colors uppercase">
                        Livescore
                    </a>

                    {{-- Results --}}
                    <a href="{{ url('/dashboard') }}" class="px-2.5 py-1 text-[11.5px] font-bold text-text-secondary hover:text-white transition-colors uppercase">
                        Results
                    </a>

                    {{-- Promotions --}}
                    <a href="{{ url('/') }}#promos" class="px-2.5 py-1 text-[11.5px] font-bold text-text-secondary hover:text-white transition-colors uppercase">
                        Promotions
                    </a>

                    {{-- Loyalty --}}
                    <a href="{{ url('/dashboard') }}" class="px-2.5 py-1 text-[11.5px] font-black text-purple-200 hover:text-white transition-colors uppercase">
                        Sporty Loyalty
                    </a>

                    {{-- App Download with QR --}}
                    <div
                        @mouseenter="activeMegaMenu = 'app-scrolled'"
                        @mouseleave="activeMegaMenu = null"
                        class="relative py-3"
                    >
                        <a href="#" class="px-2.5 py-1 text-[11.5px] font-bold text-text-secondary hover:text-white transition-colors uppercase flex items-center gap-0.5">
                            <span>App</span>
                            <span class="bg-[#fff000] text-black text-[5px] font-black px-1 py-0.2 rounded ml-1 animate-pulse uppercase">HOT</span>
                        </a>

                        {{-- App QR Popover --}}
                        <div
                            x-show="activeMegaMenu === 'app-scrolled'"
                            x-transition
                            class="absolute right-0 top-full mt-1 w-56 header-dropdown-card rounded-2xl p-4 z-50 text-white text-center shadow-2xl"
                            x-cloak
                        >
                            <p class="text-[9px] uppercase tracking-widest font-black text-accent mb-2">DOWNLOAD APP</p>
                            <div class="w-28 h-28 bg-white p-2 rounded-2xl mx-auto flex items-center justify-center">
                                <i class="fas fa-qrcode text-deep-space text-5xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Row 2 Right: GMT timezone offset switcher --}}
                <div class="relative">
                    <button
                        @click="timezoneOpen = !timezoneOpen"
                        @click.away="timezoneOpen = false"
                        class="flex items-center gap-1 text-[10px] font-bold text-text-secondary hover:text-white transition-all focus:outline-none cursor-pointer"
                    >
                        <i class="far fa-clock text-accent"></i>
                        <span x-text="currentTimezone"></span>
                        <i class="fas fa-chevron-down text-[5px] ml-0.5 opacity-55"></i>
                    </button>
                    
                    {{-- Timezone offset switcher dropdown --}}
                    <div
                        x-show="timezoneOpen"
                        x-transition:enter="transition ease-out duration-250"
                        x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                        class="absolute right-0 mt-2.5 w-48 rounded-2xl header-dropdown-card py-1.5 z-50 text-[11px] origin-top-right"
                        x-cloak
                    >
                        <div class="px-3.5 py-2 border-b border-white/[0.06] text-text-secondary uppercase font-bold text-[8px] tracking-wider">
                            Set Match timezone
                        </div>
                        <div class="py-1">
                            <button @click="selectTimezone(-8, 'GMT-08:00')" class="w-full text-left px-4 py-2 hover:bg-accent/5 hover:text-accent transition-colors flex justify-between"><span>Pacific Time</span><span class="font-mono text-[9px] opacity-60">GMT-8</span></button>
                            <button @click="selectTimezone(-7, 'GMT-07:00')" class="w-full text-left px-4 py-2 hover:bg-accent/5 hover:text-accent transition-colors flex justify-between"><span>Mountain Time</span><span class="font-mono text-[9px] opacity-60">GMT-7</span></button>
                            <button @click="selectTimezone(-5, 'GMT-05:00')" class="w-full text-left px-4 py-2 hover:bg-accent/5 hover:text-accent transition-colors flex justify-between"><span>Eastern Time</span><span class="font-mono text-[9px] opacity-60">GMT-5</span></button>
                            <button @click="selectTimezone(0, 'GMT+00:00')" class="w-full text-left px-4 py-2 hover:bg-accent/5 hover:text-accent transition-colors flex justify-between"><span>London / UTC</span><span class="font-mono text-[9px] opacity-60">GMT+0</span></button>
                            <button @click="selectTimezone(1, 'GMT+01:00')" class="w-full text-left px-4 py-2 hover:bg-accent/5 hover:text-accent transition-colors flex justify-between"><span>🇳🇬 Lagos WAT</span><span class="font-mono text-[9px] opacity-60">GMT+1</span></button>
                            <button @click="selectTimezone(2, 'GMT+02:00')" class="w-full text-left px-4 py-2 hover:bg-accent/5 hover:text-accent transition-colors flex justify-between"><span>Joburg / CAT</span><span class="font-mono text-[9px] opacity-60">GMT+2</span></button>
                            <button @click="selectTimezone(3, 'GMT+03:00')" class="w-full text-left px-4 py-2 hover:bg-accent/5 hover:text-accent transition-colors flex justify-between"><span>Nairobi / EAT</span><span class="font-mono text-[9px] opacity-60">GMT+3</span></button>
                            <button @click="selectTimezone(8, 'GMT+08:00')" class="w-full text-left px-4 py-2 hover:bg-accent/5 hover:text-accent transition-colors flex justify-between"><span>Singapore CST</span><span class="font-mono text-[9px] opacity-60">GMT+8</span></button>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

    {{-- ==================== DESKTOP SCROLLED SINGLE ROW LAYOUT ==================== --}}
    <div x-show="isScrolled" x-transition.opacity.duration.200ms class="hidden lg:flex w-full bg-[#050816] h-12 items-center justify-between px-6 border-b border-white/[0.05]" x-cloak>
        {{-- Left: Logo --}}
        <div class="flex items-center gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-2 group" aria-label="SEGYRICBET Home">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-accent to-cyber-blue flex items-center justify-center shadow-md">
                    <span class="text-[#050816] font-display font-black text-sm">S</span>
                </div>
                <span class="text-sm font-display font-black tracking-tight text-white select-none">SEGYRIC<span class="text-accent">BET</span></span>
            </a>
        </div>

        {{-- Center: Navigation Links --}}
        <div class="flex items-center gap-1.5 h-full">
            {{-- Sports (Active Slanted Tab) --}}
            <div class="relative h-full flex items-center px-1">
                <a href="{{ url('/dashboard') }}" class="relative z-10 px-4 py-1 bg-accent text-[#050816] text-[11px] font-black uppercase tracking-wider rounded-sm transform skew-x-[-12deg] flex items-center justify-center shadow-sm shadow-accent/5">
                    <span class="transform skew-x-[12deg]">Sports</span>
                </a>
            </div>

            {{-- Live Betting --}}
            <a href="{{ url('/dashboard') }}" class="px-2.5 py-1 text-[11.5px] font-bold text-text-secondary hover:text-white transition-colors uppercase">
                Live Betting
            </a>

            {{-- Games --}}
            <a href="{{ url('/') }}#casino" class="px-2.5 py-1 text-[11.5px] font-bold text-text-secondary hover:text-white transition-colors uppercase">
                Games
            </a>

            {{-- Virtuals --}}
            <a href="{{ url('/dashboard') }}?sport=virtuals" class="px-2.5 py-1 text-[11.5px] font-bold text-text-secondary hover:text-white transition-colors uppercase">
                Virtuals
            </a>

            {{-- Jackpot --}}
            <a href="{{ url('/') }}#promos" class="px-2.5 py-1 text-[11.5px] font-black text-[#fff000] hover:text-yellow-200 transition-colors uppercase">
                Jackpot
            </a>

            {{-- Livescore --}}
            <a href="{{ url('/dashboard') }}" class="px-2.5 py-1 text-[11.5px] font-bold text-text-secondary hover:text-white transition-colors uppercase">
                Livescore
            </a>

            {{-- Results --}}
            <a href="{{ url('/dashboard') }}" class="px-2.5 py-1 text-[11.5px] font-bold text-text-secondary hover:text-white transition-colors uppercase">
                Results
            </a>

            {{-- Promotions --}}
            <a href="{{ url('/') }}#promos" class="px-2.5 py-1 text-[11.5px] font-bold text-text-secondary hover:text-white transition-colors uppercase">
                Promotions
            </a>

            {{-- Loyalty --}}
            <a href="{{ url('/dashboard') }}" class="px-2.5 py-1 text-[11.5px] font-black text-purple-200 hover:text-white transition-colors uppercase">
                Sporty Loyalty
            </a>

            {{-- App --}}
            <div @mouseenter="activeMegaMenu = 'app-scrolled'" @mouseleave="activeMegaMenu = null" class="relative py-3">
                <a href="#" class="px-2.5 py-1 text-[11.5px] font-bold text-text-secondary hover:text-white transition-colors uppercase flex items-center gap-0.5">
                    <span>App</span>
                    <span class="bg-[#fff000] text-black text-[5px] font-black px-1 py-0.2 rounded ml-1 animate-pulse uppercase">HOT</span>
                </a>
                <div x-show="activeMegaMenu === 'app-scrolled'" x-transition class="absolute right-0 top-full mt-1 w-56 header-dropdown-card rounded-2xl p-4 z-50 text-white text-center shadow-2xl" x-cloak>
                    <p class="text-[9px] uppercase tracking-widest font-black text-accent mb-2">DOWNLOAD APP</p>
                    <div class="w-28 h-28 bg-white p-2 rounded-2xl mx-auto flex items-center justify-center">
                        <i class="fas fa-qrcode text-deep-space text-5xl"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: User Info --}}
        <div class="flex items-center gap-4 text-white">
            @auth
            <div class="flex flex-col items-end">
                <div class="flex items-center gap-1.5">
                    <span class="text-xs font-mono font-black text-accent">
                        {{ $headerSymbol }}<span x-show="showBalance" x-text="Number(headerBalance).toLocaleString(undefined, {minimumFractionDigits: 2})"></span><span x-show="!showBalance" x-cloak>******</span>
                    </span>
                    <button @click="toggleBalance()" class="text-white/70 hover:text-white text-[10px]">
                        <i class="fas" :class="showBalance ? 'fa-eye' : 'fa-eye-slash'"></i>
                    </button>
                    <button @click="refreshBalance()" class="text-white/70 hover:text-white text-[10px]">
                        <i class="fas fa-rotate-right" :class="balanceRefreshing ? 'animate-spin' : ''"></i>
                    </button>
                </div>
                <span class="text-[8px] text-white/50 font-mono mt-0.5 leading-none" x-text="timeStr"></span>
            </div>
            
            <a href="{{ route('wallet.deposit') }}" class="text-xs font-black uppercase text-accent hover:text-white transition-colors hover:underline">
                Deposit
            </a>

            <div class="relative">
                <button @click="profileOpen = !profileOpen" @click.away="profileOpen = false" class="flex items-center gap-1 text-xs font-bold text-white hover:text-white/80 focus:outline-none">
                    <span>My Account</span>
                    <i class="fas fa-chevron-down text-[7px] text-white/70"></i>
                </button>
                @include('layouts.profile-dropdown')
            </div>
            @else
            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold text-white/95 hover:text-white transition-all">Login</a>
                <a href="{{ route('signup') }}" class="px-3.5 py-1.5 rounded-xl bg-accent text-deep-space font-black uppercase text-[10px] tracking-wider transition-all hover:bg-accent-dark shadow-md shadow-accent/10">Join Now</a>
            </div>
            @endauth
        </div>
    </div>

    {{-- ==================== MOBILE LAYOUT (Clean Header with logo and auth) ==================== --}}
    <div class="lg:hidden w-full h-16 flex items-center justify-between px-4 border-b border-white/[0.05] bg-[#050816]">
        {{-- Mobile Left: Logo --}}
        <div class="flex items-center">
            <a href="{{ url('/') }}" class="flex items-center gap-2 group flex-shrink-0" aria-label="SEGYRICBET Home">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-accent to-cyber-blue flex items-center justify-center shadow-md">
                    <span class="text-[#050816] font-display font-black text-sm">S</span>
                </div>
                <span class="text-sm font-display font-black tracking-tight text-white leading-none">
                    SEGYRIC<span class="text-accent">BET</span>
                </span>
            </a>
        </div>

        {{-- Mobile Right Panel: Wallet / Auth --}}
        <div class="flex items-center gap-2.5">
            @auth
            <div onclick="window.location.href='{{ url('/dashboard') }}'" class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/[0.02] border border-white/[0.05] cursor-pointer">
                <i class="fas fa-wallet text-accent text-[9px]"></i>
                <span class="text-xs font-bold text-white font-mono leading-none">
                    {{ $headerSymbol }}<span x-text="Number(headerBalance).toLocaleString(undefined, {minimumFractionDigits: 2})"></span>
                </span>
            </div>
            <a href="{{ route('wallet.deposit') }}" class="px-3 py-1.5 rounded-xl bg-accent text-deep-space font-black uppercase text-[9px] tracking-wider active:scale-95 transition-transform shadow-md">
                Deposit
            </a>
            @else
            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}" class="px-2.5 py-1.5 rounded-xl text-xs font-semibold text-white/95 hover:text-white">Login</a>
                <a href="{{ route('signup') }}" class="px-3 py-1.5 rounded-xl bg-accent text-deep-space font-black uppercase text-[9px] tracking-wider shadow-md">Join Now</a>
            </div>
            @endauth
        </div>
    </div>


    {{-- ==================== SPORTS SUB-NAVIGATION BAR (Under Header) ==================== --}}
    <div class="hidden lg:flex w-full bg-[#0F172A] border-b border-white/[0.05] h-10 items-center justify-between px-8 select-none z-40 relative">
        <div class="max-w-[1600px] w-full mx-auto flex items-center justify-between">
            
            <div class="flex items-center gap-6 h-full text-[11px] font-bold text-text-secondary">
                <a href="{{ route('dashboard') }}" @click.prevent="filterSport('all')" class="hover:text-accent transition-colors py-2 flex items-center gap-1">
                    <i class="fas fa-home text-[10px]"></i>
                    <span>Home</span>
                </a>
                <a href="{{ route('dashboard') }}?sport=football" @click.prevent="filterSport('football')" class="hover:text-accent transition-colors py-2 flex items-center gap-1.5">
                    <span>⚽ Football</span>
                </a>
                <a href="{{ route('dashboard') }}?sport=virtual-football" @click.prevent="filterSport('virtual-football')" class="hover:text-accent transition-colors py-2 flex items-center gap-1.5">
                    <span>🏟️ vFootball</span>
                </a>
                <a href="{{ route('dashboard') }}?sport=basketball" @click.prevent="filterSport('basketball')" class="hover:text-accent transition-colors py-2 flex items-center gap-1.5">
                    <span>🏀 Basketball</span>
                </a>
                <a href="{{ route('dashboard') }}?sport=tennis" @click.prevent="filterSport('tennis')" class="hover:text-accent transition-colors py-2 flex items-center gap-1.5">
                    <span>🎾 Tennis</span>
                </a>
                <a href="{{ route('dashboard') }}?sport=efootball" @click.prevent="filterSport('efootball')" class="hover:text-accent transition-colors py-2 flex items-center gap-1.5">
                    <span>🎮 eFootball</span>
                </a>
                <a href="{{ route('dashboard') }}?sport=table-tennis" @click.prevent="filterSport('table-tennis')" class="hover:text-accent transition-colors py-2 flex items-center gap-1.5">
                    <span>🏓 Table Tennis</span>
                </a>
                <a href="{{ route('dashboard') }}?sport=ebasketball" @click.prevent="filterSport('ebasketball')" class="hover:text-accent transition-colors py-2 flex items-center gap-1.5">
                    <span>🎮 eBasketball</span>
                </a>
                <a href="{{ route('dashboard') }}?sport=ice-hockey" @click.prevent="filterSport('ice-hockey')" class="hover:text-accent transition-colors py-2 flex items-center gap-1.5">
                    <span>🏒 Ice Hockey</span>
                </a>
                <a href="{{ route('dashboard') }}?sport=handball" @click.prevent="filterSport('handball')" class="hover:text-accent transition-colors py-2 flex items-center gap-1.5">
                    <span>🤾 Handball</span>
                </a>
                <div x-data="{ open: false }" @click.away="open = false" class="relative py-2">
                    <button @click="open = !open" 
                            class="hover:text-accent text-text-secondary transition-all flex items-center gap-1.5 focus:outline-none font-extrabold tracking-wide uppercase text-[10px]">
                        <span>More Sports</span>
                        <i class="fas fa-chevron-down text-[6px] transition-transform duration-300" :class="open ? 'rotate-180 text-accent' : 'opacity-70'"></i>
                    </button>
                    
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-250"
                         x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                         class="absolute left-0 top-full mt-2 w-56 rounded-2xl p-2 z-50 text-[10.5px] space-y-0.5"
                         style="background: #ffffff; border: 1px solid #f1f5f9; border-top: 2.5px solid #00FF88; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.15), 0 10px 10px -5px rgba(0,0,0,0.08);"
                         x-cloak>
                        
                        <template x-for="s in [
                            { name: 'Rugby', key: 'rugby', emoji: '🏉' },
                            { name: 'Cricket', key: 'cricket', emoji: '🏏' },
                            { name: 'Baseball', key: 'baseball', emoji: '⚾' },
                            { name: 'Golf', key: 'golf', emoji: '⛳' },
                            { name: 'MMA / Boxing', key: 'mma', emoji: '🥊' },
                            { name: 'Volleyball', key: 'volleyball', emoji: '🏐' },
                            { name: 'Darts', key: 'darts', emoji: '🎯' }
                        ]" :key="s.key">
                            <a :href="'{{ route('dashboard') }}?sport=' + s.key" 
                               @click.prevent="open = false; filterSport(s.key)" 
                               class="flex items-center justify-between px-3 py-2 rounded-xl text-slate-700 hover:bg-slate-50 hover:text-[#00b06b] transition-all group font-bold">
                                <span class="flex items-center gap-2.5">
                                    <span class="w-6.5 h-6.5 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-center text-xs group-hover:bg-accent/15 group-hover:border-accent/30 group-hover:text-accent transition-all duration-300" x-text="s.emoji"></span>
                                    <span x-text="s.name"></span>
                                </span>
                                <i class="fas fa-chevron-right text-[6px] text-slate-300 group-hover:text-[#00b06b] group-hover:translate-x-0.5 transition-all duration-300"></i>
                            </a>
                        </template>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

</header>

{{-- Header Spacer: pushes content below the fixed header --}}
{{-- Mobile: h-16 (64px). Desktop: h-[136px] when not scrolled, h-[88px] when scrolled --}}
<div :class="isScrolled ? 'lg:h-[88px]' : 'lg:h-[136px]'" class="h-16 lg:h-[136px] transition-all duration-300"></div>

</div>{{-- /headerScope Alpine wrapper --}}

@push('styles')
<style>
    /* Premium Glassmorphism Header Dropdown Card styling (Dark Theme by default) */
    .header-dropdown-card {
        background-color: #080c1a !important;
        background-image: linear-gradient(135deg, rgba(15, 20, 35, 0.98) 0%, rgba(8, 12, 26, 0.99) 100%) !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        border-top: 2.5px solid #00FF88 !important; /* Brand neon-green indicator */
        box-shadow: 
            0 24px 50px -10px rgba(0, 0, 0, 0.85),
            0 0 45px 0 rgba(0, 255, 136, 0.03),
            inset 0 1px 1px 0 rgba(255, 255, 255, 0.08) !important;
        backdrop-filter: blur(24px) saturate(1.8) !important;
        -webkit-backdrop-filter: blur(24px) saturate(1.8) !important;
    }
    /* White modern & sleek user dropdown */
    .header-profile-dropdown-card {
        background: #ffffff !important;
        border: 1px solid #f1f5f9 !important;
        border-top: 2.5px solid #00FF88 !important;
        box-shadow: 
            0 20px 25px -5px rgba(0, 0, 0, 0.15), 
            0 10px 10px -5px rgba(0, 0, 0, 0.08),
            0 0 40px 0 rgba(0, 255, 136, 0.02) !important;
    }
    .badge-gold-light {
        background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%) !important;
        color: #0f172a !important;
    }
</style>
@endpush