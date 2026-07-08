@php
    $navUser = auth()->user();
    $navBalance = 0;
    $navSymbol = '₦';
    $currencyCode = 'NGN';
    if ($navUser) {
        $wallet = \Illuminate\Support\Facades\DB::table('wallets')->where('user_id', $navUser->id)->first();
        $navBalance = $wallet ? ($wallet->balance + $wallet->bonus_balance) : 0;
        $symbols = [
            'USD' => '$', 'EUR' => '€', 'GBP' => '£', 'JPY' => '¥', 'CNY' => '¥',
            'CHF' => 'CHF', 'CAD' => 'C$', 'AUD' => 'A$', 'NZD' => 'NZ$',
            'SEK' => 'kr', 'NOK' => 'kr', 'DKK' => 'kr', 'ISK' => 'kr',
            'PLN' => 'zł', 'CZK' => 'Kč', 'HUF' => 'Ft', 'RON' => 'lei',
            'BGN' => 'лв', 'TRY' => '₺',
            'NGN' => '₦', 'GHS' => 'GH₵', 'KES' => 'KSh', 'ZAR' => 'R',
            'UGX' => 'USh', 'TZS' => 'TSh', 'RWF' => 'RF', 'XAF' => 'FCFA',
            'XOF' => 'CFA', 'EGP' => 'E£',
            'BRL' => 'R$', 'MXN' => 'MX$', 'ARS' => 'AR$', 'PEN' => 'S/',
            'INR' => '₹', 'PHP' => '₱', 'THB' => '฿', 'MYR' => 'RM',
            'SGD' => 'S$', 'HKD' => 'HK$', 'KRW' => '₩', 'IDR' => 'Rp',
            'AED' => 'د.إ', 'SAR' => '﷼', 'ILS' => '₪',
        ];
        $navSymbol = $symbols[strtoupper($navUser->currency)] ?? $navUser->currency;
        $currencyCode = strtoupper($navUser->currency);
    }

    if (!function_exists('resolveSportMetaNav')) {
        function resolveSportMetaNav($sportKeyRaw) {
            $sportKeyRaw = strtolower($sportKeyRaw);
            $parts = explode('_', $sportKeyRaw);
            $base = $parts[0];
            $mapping = [
                'soccer' => ['name' => 'Football', 'key' => 'football', 'emoji' => '⚽', 'icon' => 'fa-futbol'],
                'football' => ['name' => 'Football', 'key' => 'football', 'emoji' => '⚽', 'icon' => 'fa-futbol'],
                'basketball' => ['name' => 'Basketball', 'key' => 'basketball', 'emoji' => '🏀', 'icon' => 'fa-basketball-ball'],
                'tennis' => ['name' => 'Tennis', 'key' => 'tennis', 'emoji' => '🎾', 'icon' => 'fa-table-tennis'],
                'cricket' => ['name' => 'Cricket', 'key' => 'cricket', 'emoji' => '🏏', 'icon' => 'fa-baseball-ball'],
                'rugby' => ['name' => 'Rugby', 'key' => 'rugby', 'emoji' => '🏉', 'icon' => 'fa-solid fa-rugby-ball'],
                'baseball' => ['name' => 'Baseball', 'key' => 'baseball', 'emoji' => '⚾', 'icon' => 'fa-solid fa-baseball-ball'],
                'icehockey' => ['name' => 'Ice Hockey', 'key' => 'hockey', 'emoji' => '🏒', 'icon' => 'fa-hockey-puck'],
                'hockey' => ['name' => 'Hockey', 'key' => 'hockey', 'emoji' => '🏒', 'icon' => 'fa-hockey-puck'],
                'americanfootball' => ['name' => 'American Football', 'key' => 'american-football', 'emoji' => '🏈', 'icon' => 'fa-solid fa-football-ball'],
                'golf' => ['name' => 'Golf', 'key' => 'golf', 'emoji' => '⛳', 'icon' => 'fa-golf-ball'],
                'mma' => ['name' => 'MMA', 'key' => 'mma', 'emoji' => '🥊', 'icon' => 'fa-solid fa-fist-raised'],
                'boxing' => ['name' => 'Boxing', 'key' => 'boxing', 'emoji' => '🥊', 'icon' => 'fa-solid fa-fist-raised'],
                'esports' => ['name' => 'Esports', 'key' => 'esports', 'emoji' => '🎮', 'icon' => 'fa-gamepad'],
                'aussierules' => ['name' => 'Aussie Rules', 'key' => 'aussie-rules', 'emoji' => '🏉', 'icon' => 'fa-solid fa-rugby-ball'],
                'rugbyleague' => ['name' => 'Rugby League', 'key' => 'rugby-league', 'emoji' => '🏉', 'icon' => 'fa-solid fa-rugby-ball'],
                'politics' => ['name' => 'Politics', 'key' => 'politics', 'emoji' => '🏛️', 'icon' => 'fa-solid fa-landmark'],
                'tabletennis' => ['name' => 'Table Tennis', 'key' => 'table-tennis', 'emoji' => '🏓', 'icon' => 'fa-table-tennis']
            ];
            if (isset($mapping[$base])) {
                return $mapping[$base];
            }
            $prettyName = ucfirst($base);
            $prettyName = preg_replace('/(?<!^)(?=[A-Z])/', ' ', $prettyName);
            return [
                'name' => $prettyName,
                'key' => strtolower(str_replace(' ', '-', $prettyName)),
                'emoji' => '🏆',
                'icon' => 'fa-trophy'
            ];
        }
    }

    $navLiveMatches = \Illuminate\Support\Facades\DB::table('live_matches')->get();
    $navSportsGroups = [];
    foreach ($navLiveMatches as $match) {
        $meta = resolveSportMetaNav($match->sport_key);
        $sportKey = $meta['key'];
        if (!isset($navSportsGroups[$sportKey])) {
            $navSportsGroups[$sportKey] = [
                'name' => $meta['name'],
                'key' => $sportKey,
                'icon' => $meta['icon'],
                'emoji' => $meta['emoji'],
                'count' => 0,
                'leagues' => []
            ];
        }
        $navSportsGroups[$sportKey]['count']++;
        if (!in_array($match->sport_title, $navSportsGroups[$sportKey]['leagues'])) {
            $navSportsGroups[$sportKey]['leagues'][] = $match->sport_title;
        }
    }
    $navFinalSports = [];
    foreach ($navSportsGroups as $sportKey => $group) {
        $leagues = $group['leagues'];
        sort($leagues);
        $navFinalSports[] = [
            'name' => $group['name'],
            'key' => $group['key'],
            'icon' => $group['icon'],
            'emoji' => $group['emoji'],
            'count' => $group['count'],
            'leagues' => $leagues,
            'favorite' => in_array($group['name'], ['Football', 'Basketball', 'Esports']),
        ];
    }
    usort($navFinalSports, function($a, $b) {
        return strcasecmp($a['name'], $b['name']);
    });
    if (empty($navFinalSports)) {
        $navFinalSports = [
            ['name' => 'Football', 'key' => 'football', 'icon' => 'fa-futbol', 'emoji' => '⚽', 'count' => 5, 'leagues' => ['Premier League', 'Champions League'], 'favorite' => true],
            ['name' => 'Basketball', 'key' => 'basketball', 'icon' => 'fa-basketball-ball', 'emoji' => '🏀', 'count' => 3, 'leagues' => ['NBA'], 'favorite' => true],
            ['name' => 'Tennis', 'key' => 'tennis', 'icon' => 'fa-table-tennis', 'emoji' => '🎾', 'count' => 2, 'leagues' => ['Wimbledon'], 'favorite' => false],
            ['name' => 'Esports', 'key' => 'esports', 'icon' => 'fa-gamepad', 'emoji' => '🎮', 'count' => 4, 'leagues' => ['CS2 Major'], 'favorite' => true]
        ];
    }

    $rawLiveMatches = [];
    foreach ($navLiveMatches as $m) {
        $meta = resolveSportMetaNav($m->sport_key);
        $rawLiveMatches[] = [
            'id' => $m->id,
            'sport' => $meta['key'],
            'sportName' => $meta['name'],
            'emoji' => $meta['emoji'],
            'league' => $m->sport_title,
            'teamA' => $m->home_team,
            'teamB' => $m->away_team,
            'oddA' => $m->odds_home ? number_format($m->odds_home, 2) : '1.85',
            'oddX' => $m->odds_draw ? number_format($m->odds_draw, 2) : '3.20',
            'oddB' => $m->odds_away ? number_format($m->odds_away, 2) : '2.40',
            'status' => $m->status,
            'time' => date('H:i', strtotime($m->commence_time)),
            'date' => date('d M', strtotime($m->commence_time)),
        ];
    }
    if (empty($rawLiveMatches)) {
        $rawLiveMatches = [
            ['id' => 1, 'sport' => 'football', 'sportName' => 'Football', 'emoji' => '⚽', 'league' => 'Premier League', 'teamA' => 'Arsenal', 'teamB' => 'Chelsea', 'oddA' => '1.95', 'oddX' => '3.40', 'oddB' => '3.80', 'status' => 'live', 'time' => '65\'', 'date' => 'Today'],
            ['id' => 2, 'sport' => 'football', 'sportName' => 'Football', 'emoji' => '⚽', 'league' => 'Champions League', 'teamA' => 'Real Madrid', 'teamB' => 'Man City', 'oddA' => '2.40', 'oddX' => '3.50', 'oddB' => '2.60', 'status' => 'live', 'time' => '12\'', 'date' => 'Today'],
            ['id' => 3, 'sport' => 'basketball', 'sportName' => 'Basketball', 'emoji' => '🏀', 'league' => 'NBA', 'teamA' => 'LA Lakers', 'teamB' => 'Boston Celtics', 'oddA' => '1.80', 'oddX' => '-', 'oddB' => '2.05', 'status' => 'upcoming', 'time' => '23:30', 'date' => 'Today'],
            ['id' => 4, 'sport' => 'esports', 'sportName' => 'Esports', 'emoji' => '🎮', 'league' => 'CS2 Major', 'teamA' => 'Natus Vincere', 'teamB' => 'FaZe Clan', 'oddA' => '1.65', 'oddX' => '-', 'oddB' => '2.10', 'status' => 'live', 'time' => 'Map 2', 'date' => 'Today']
        ];
    }
@endphp

{{-- ==================== STYLING SCOPE FOR MOBILE SPA SHELL ==================== --}}
<style>
    /* Scoped theme variables matching Segyricbet's dark/light style colors */
    :root {
        --bg-primary: #050816;
        --bg-secondary: #0F172A;
        --text-primary: #ffffff;
        --text-secondary: #94A3B8;
        --border-color: rgba(255, 255, 255, 0.05);
        --glass-bg: #0F172A;
        --card-bg: #0F172A;
        --shadow-color: rgba(0, 0, 0, 0.5);
        --input-bg: #1E293B;
    }
    .light-mode {
        --bg-primary: #F8FAFC;
        --bg-secondary: #ffffff;
        --text-primary: #0F172A;
        --text-secondary: #64748B;
        --border-color: rgba(15, 23, 42, 0.08);
        --glass-bg: rgba(255, 255, 255, 0.8);
        --card-bg: #ffffff;
        --shadow-color: rgba(0, 0, 0, 0.06);
        --input-bg: #F1F5F9;
    }

    .segyric-mobile-shell {
        color: var(--text-primary);
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        font-family: 'Inter', sans-serif;
    }

    /* Transition classes */
    .transition-smooth {
        transition: all 400ms cubic-bezier(0.16, 1, 0.3, 1);
    }

    .card-premium-mobile {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        transition: all 300ms cubic-bezier(0.16, 1, 0.3, 1);
    }

    .input-premium-mobile {
        background: var(--input-bg);
        border: 1px solid var(--border-color);
        color: var(--text-primary);
        border-radius: 6px;
        transition: all 250ms ease;
    }

    .haptic-pulse:active {
        transform: scale(0.97);
    }

    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    /* SportyBet odds grid boxes */
    .segyric-mobile-shell .sporty-odds-box {
        background-color: #e6f7eb;
        border: 1.5px solid transparent;
        color: #121315;
        border-radius: 4px;
        transition: all 150ms ease;
    }
    .segyric-mobile-shell .sporty-odds-box.active {
        background-color: #00b050;
        color: #ffffff;
    }
    .light-mode .segyric-mobile-shell .sporty-odds-box {
        background-color: #eaf8ee;
    }
</style>

<div x-data="mobileNavComponent()" class="md:hidden segyric-mobile-shell flex flex-col transition-smooth" :class="mobileTab === 'page' ? 'fixed inset-0 pointer-events-none bg-transparent' : 'fixed inset-0 z-[90] bg-[var(--bg-primary)]'">
    
    {{-- ==================== MOBILE GLOBAL HEADER (ONLY ON SPORTS TAB) ==================== --}}
    <template x-if="mobileTab === 'sports'">
        <header class="sticky top-0 left-0 right-0 z-[95] px-3.5 py-2.5 flex items-center justify-between bg-[var(--bg-secondary)] border-b border-[var(--border-color)] shadow-md select-none">
            {{-- Brand Logo on far left --}}
            <div class="flex items-center gap-2 cursor-pointer" @click="mobileTab = 'sports'; sportsFilter = 'all';">
                <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-[#00FF88] to-[#00E5FF] flex items-center justify-center shadow-md">
                    <span class="text-[#050816] font-display font-black text-xs">S</span>
                </div>
                <span class="text-sm font-display font-black tracking-tight text-white select-none">SEGYRIC<span class="text-[#00FF88]">BET</span></span>
            </div>

            {{-- Center search icon --}}
            <div class="flex-1 flex justify-center pl-10">
                <button @click="mobileTab = 'az'" class="text-white hover:text-[#00FF88] transition-colors">
                    <i class="fas fa-search text-base"></i>
                </button>
            </div>

            {{-- Right side NGN balance pill or auth buttons --}}
            <div class="flex items-center gap-2">
                @auth
                    {{-- NGN Balance display button --}}
                    <div class="relative flex items-center gap-1.5 bg-black/20 hover:bg-black/35 rounded-full py-1.5 px-3 border border-white/10 cursor-pointer transition-colors"
                         @click="balanceDropdownOpen = !balanceDropdownOpen">
                        <div class="w-4 h-4 rounded-full bg-[#00FF88] flex items-center justify-center text-[#050816] font-black text-[9px]">S</div>
                        <span class="font-mono text-xs font-black text-white" x-text="'{{ $currencyCode }} ' + Number(walletBalance).toFixed(2)"></span>
                        <i class="fas fa-caret-down text-[10px] text-white"></i>

                        {{-- Dropdown wallet card options --}}
                        <div x-show="balanceDropdownOpen" 
                             @click.away="balanceDropdownOpen = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="absolute right-0 top-full mt-2 w-48 bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-lg shadow-xl py-1 z-[100] text-xs text-white">
                            <div class="px-3 py-2 border-b border-[var(--border-color)]">
                                <p class="text-[9px] text-[var(--text-secondary)] uppercase tracking-wider font-bold">Total Balance</p>
                                <p class="font-mono font-black text-[#00FF88] mt-0.5" x-text="'{{ $navSymbol }}' + Number(walletBalance).toFixed(2)"></p>
                            </div>
                            <a href="{{ route('wallet.deposit') }}" class="flex items-center gap-2 px-3 py-2 hover:bg-white/5 font-semibold">
                                <i class="fas fa-wallet text-[#00FF88] text-center w-4"></i> Deposit Funds
                            </a>
                            <a href="{{ route('wallet.withdraw') }}" class="flex items-center gap-2 px-3 py-2 hover:bg-white/5 font-semibold">
                                <i class="fas fa-hand-holding-dollar text-cyan-400 text-center w-4"></i> Withdraw Funds
                            </a>
                        </div>
                    </div>

                    {{-- Green deposit shortcut button --}}
                    <a href="{{ route('wallet.deposit') }}" class="bg-[#00FF88] text-[#050816] font-black text-[11px] px-3.5 py-1.5 rounded hover:scale-105 active:scale-95 transition-transform uppercase tracking-wider flex items-center justify-center">
                        Deposit
                    </a>
                @else
                    {{-- Log In / Register options --}}
                    <a href="{{ route('login') }}" class="text-white hover:text-[#00FF88] font-bold text-xs px-2 py-1.5 transition-colors uppercase tracking-wider">Log In</a>
                    <a href="{{ route('signup') }}" class="bg-[#00FF88] hover:bg-[#00cc6a] text-[#050816] font-black text-xs px-3.5 py-1.5 rounded transition-transform active:scale-95 uppercase tracking-wider shadow-md">Register</a>
                @endauth
            </div>
        </header>
    </template>

    {{-- ==================== VIEW PORTS ==================== --}}
    <main class="flex-1 pb-24 overflow-y-auto no-scrollbar">

        {{-- ⚽ TAB 1: SPORT --}}
        <div x-show="mobileTab === 'sports'" x-transition:enter="transition-smooth" class="space-y-4">
            
            {{-- Horizontal Scroll square promo tiles --}}
            <div class="flex gap-2.5 overflow-x-auto no-scrollbar py-3 px-3.5 bg-black/10">
                <div @click="mobileTab = 'games'" class="flex-shrink-0 w-24 h-24 rounded-lg bg-[#222] border border-white/[0.04] p-2 flex flex-col justify-between cursor-pointer relative overflow-hidden group shadow-lg">
                    <div class="absolute -right-2 -bottom-2 text-red-500/10 text-6xl rotate-12"><i class="fas fa-plane"></i></div>
                    <span class="text-[9px] font-black text-white/40 uppercase tracking-widest leading-none">Crash</span>
                    <h3 class="text-[10px] font-extrabold text-white leading-tight z-10">Sporty Jet<br><span class="text-[#ff3366]">Mania</span></h3>
                </div>
                <div @click="mobileTab = 'games'" class="flex-shrink-0 w-24 h-24 rounded-lg bg-[#222] border border-white/[0.04] p-2 flex flex-col justify-between cursor-pointer relative overflow-hidden group shadow-lg">
                    <div class="absolute -right-2 -bottom-2 text-yellow-500/10 text-6xl rotate-12"><i class="fas fa-circle-nodes"></i></div>
                    <span class="text-[9px] font-black text-white/40 uppercase tracking-widest leading-none">Lottery</span>
                    <h3 class="text-[10px] font-extrabold text-white leading-tight z-10">Lucky<br><span class="text-yellow-400">Numbers</span></h3>
                </div>
                <div @click="mobileTab = 'games'" class="flex-shrink-0 w-24 h-24 rounded-lg bg-[#222] border border-white/[0.04] p-2 flex flex-col justify-between cursor-pointer relative overflow-hidden group shadow-lg">
                    <div class="absolute -right-2 -bottom-2 text-cyan-500/10 text-6xl rotate-12"><i class="fas fa-robot"></i></div>
                    <span class="text-[9px] font-black text-white/40 uppercase tracking-widest leading-none">Bots</span>
                    <h3 class="text-[10px] font-extrabold text-white leading-tight z-10">AutoBet<br><span class="text-cyan-400">System</span></h3>
                </div>
                <div @click="mobileTab = 'games'" class="flex-shrink-0 w-24 h-24 rounded-lg bg-[#222] border border-white/[0.04] p-2 flex flex-col justify-between cursor-pointer relative overflow-hidden group shadow-lg">
                    <div class="absolute -right-2 -bottom-2 text-red-600/10 text-6xl rotate-12"><i class="fas fa-plane-departure"></i></div>
                    <span class="text-[9px] font-black text-white/40 uppercase tracking-widest leading-none">Missions</span>
                    <h3 class="text-[10px] font-extrabold text-white leading-tight z-10">Aviator<br><span class="text-red-500">Missions</span></h3>
                </div>
            </div>

            {{-- Line Sub-navigation Row --}}
            <div class="grid grid-cols-6 gap-1 bg-[var(--bg-secondary)] border-y border-[var(--border-color)] py-3 text-center text-white select-none">
                <div @click="mobileTab = 'az'; azSubTab = 'sports'" class="flex flex-col items-center gap-1 cursor-pointer">
                    <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-sm"><i class="fas fa-futbol text-[var(--text-secondary)]"></i></div>
                    <span class="text-[9px] text-[var(--text-secondary)]">All Sports</span>
                </div>
                <div @click="sportsFilter = 'live'" class="flex flex-col items-center gap-1 cursor-pointer">
                    <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-sm text-[#00E5FF]"><i class="fas fa-tower-broadcast"></i></div>
                    <span class="text-[9px] text-[var(--text-secondary)]">Live</span>
                </div>
                <div @click="mobileTab = 'betslip'; betslipSubTab = 'slip'" class="flex flex-col items-center gap-1 cursor-pointer">
                    <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-sm text-cyan-400"><i class="fas fa-file-invoice"></i></div>
                    <span class="text-[9px] text-[var(--text-secondary)]">Load Code</span>
                </div>
                <div @click="mobileTab = 'games'" class="flex flex-col items-center gap-1 cursor-pointer">
                    <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-sm text-yellow-500"><i class="fas fa-plane"></i></div>
                    <span class="text-[9px] text-[var(--text-secondary)]">Aviator</span>
                </div>
                <div @click="mobileTab = 'games'" class="flex flex-col items-center gap-1 cursor-pointer">
                    <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-sm text-[#8B5CF6]"><i class="fas fa-gamepad"></i></div>
                    <span class="text-[9px] text-[var(--text-secondary)]">Virtuals</span>
                </div>
                <div @click="window.dispatchEvent(new CustomEvent('open-mobile-shortcuts')); $dispatch('open-mobile-shortcuts')" class="flex flex-col items-center gap-1 cursor-pointer">
                    <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-sm"><i class="fas fa-ellipsis"></i></div>
                    <span class="text-[9px] text-[var(--text-secondary)]">More</span>
                </div>
            </div>

            {{-- Today's Football Horizontal scrolling pills --}}
            <div class="flex overflow-x-auto no-scrollbar border-b border-[var(--border-color)] bg-[var(--bg-secondary)]">
                <button @click="sportsFilter = 'all'" class="flex-shrink-0 px-4 py-3 text-[10px] font-black uppercase text-white border-b-2" :class="sportsFilter === 'all' ? 'border-[#00FF88]' : 'border-transparent'">Today's Football</button>
                <button @click="sportsFilter = 'football'" class="flex-shrink-0 px-4 py-3 text-[10px] font-bold uppercase text-[var(--text-secondary)] border-b-2" :class="sportsFilter === 'football' ? 'border-[#00FF88]' : 'border-transparent'">Football in Next 3 Hours</button>
                <button class="flex-shrink-0 px-4 py-3 text-[10px] font-bold uppercase text-[var(--text-secondary)] border-b-2 border-transparent">World Cup</button>
                <button class="flex-shrink-0 px-4 py-3 text-[10px] font-bold uppercase text-[var(--text-secondary)] border-b-2 border-transparent">Int. Friendlies</button>
            </div>

            {{-- World Cup Promo Card --}}
            <div class="mx-3.5 p-4 rounded-xl bg-gradient-to-r from-amber-800 via-amber-900 to-slate-900 flex justify-between items-center shadow-lg relative overflow-hidden">
                <div class="space-y-1.5 z-10">
                    <h2 class="text-sm font-black text-white uppercase tracking-wider">World Cup 2026</h2>
                    <p class="text-[9px] text-amber-200">Track and predict the ultimate tournament matches.</p>
                    <button class="mt-2 bg-[#00FF88] hover:bg-[#00cc6a] text-[#050816] font-black text-[9.5px] px-3.5 py-1.5 rounded flex items-center gap-1 transition-colors">
                        Go to Tournament <i class="fas fa-chevron-right text-[8px]"></i>
                    </button>
                </div>
                <div class="z-10 bg-white/10 px-2.5 py-1 rounded text-white text-[9.5px] font-bold">Country 🗺️</div>
                <div class="absolute -right-2 -bottom-2 text-7xl text-amber-500/10"><i class="fas fa-trophy"></i></div>
            </div>

            {{-- Match Card Grid --}}
            <div class="mx-3.5 card-premium-mobile p-4 bg-[var(--bg-secondary)] border border-[var(--border-color)]">
                <div class="flex justify-between items-center pb-2 border-b border-[var(--border-color)] mb-3">
                    <span class="text-[9.5px] font-black uppercase text-[#00FF88] tracking-wider flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#00FF88] animate-pulse"></span> Live Matches Grid
                    </span>
                    <span class="text-[8.5px] text-[var(--text-secondary)] uppercase tracking-wider">Fulltime 1X2 market</span>
                </div>

                {{-- Column titles --}}
                <div class="grid grid-cols-12 gap-2 text-center text-[9px] font-black text-[var(--text-secondary)] mb-1">
                    <div class="col-span-6 text-left pl-1">Teams match</div>
                    <div class="col-span-2">1</div>
                    <div class="col-span-2">X</div>
                    <div class="col-span-2">2</div>
                </div>

                <div class="space-y-3">
                    <template x-for="match in filteredMatches()" :key="match.id">
                        <div class="grid grid-cols-12 gap-2 items-center border-t border-[var(--border-color)] pt-2.5">
                            {{-- Teams details --}}
                            <div class="col-span-6 space-y-1">
                                <div class="flex items-center gap-1.5">
                                    <span class="bg-[#00FF88] text-[#050816] text-[8px] font-black px-1.5 py-0.5 rounded leading-none">Best</span>
                                    <span class="text-[9px] text-[var(--text-secondary)]" x-text="match.date + ' ' + match.time"></span>
                                </div>
                                <h4 class="text-xs font-bold text-[var(--text-primary)] leading-tight" x-text="match.teamA"></h4>
                                <h4 class="text-xs font-bold text-[var(--text-primary)] leading-tight" x-text="match.teamB"></h4>
                            </div>

                            {{-- Odds columns --}}
                            <div class="col-span-2">
                                <button @click="addToBetslip(match.teamA + ' vs ' + match.teamB, 'Home', match.oddA)" 
                                        class="w-full py-2 sporty-odds-box text-center flex flex-col justify-center haptic-pulse"
                                        :class="hasSelection(match.teamA + ' vs ' + match.teamB, 'Home') ? 'active' : ''">
                                    <span class="text-[10px] font-black" x-text="match.oddA"></span>
                                </button>
                            </div>
                            <div class="col-span-2">
                                <button @click="addToBetslip(match.teamA + ' vs ' + match.teamB, 'Draw', match.oddX)" 
                                        class="w-full py-2 sporty-odds-box text-center flex flex-col justify-center haptic-pulse"
                                        :class="hasSelection(match.teamA + ' vs ' + match.teamB, 'Draw') ? 'active' : ''">
                                    <span class="text-[10px] font-black" x-text="match.oddX"></span>
                                </button>
                            </div>
                            <div class="col-span-2">
                                <button @click="addToBetslip(match.teamA + ' vs ' + match.teamB, 'Away', match.oddB)" 
                                        class="w-full py-2 sporty-odds-box text-center flex flex-col justify-center haptic-pulse"
                                        :class="hasSelection(match.teamA + ' vs ' + match.teamB, 'Away') ? 'active' : ''">
                                    <span class="text-[10px] font-black" x-text="match.oddB"></span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Featured Header section --}}
            <div class="flex items-center gap-3 px-3.5 pt-2">
                <span class="text-sm font-black text-[var(--text-primary)]">Featured</span>
                <div class="w-[1.5px] h-4 bg-white/20"></div>
                <div class="flex items-center gap-4 text-xs font-bold text-[var(--text-secondary)]">
                    <span class="text-[#00FF88]">Matches</span>
                    <span>Games</span>
                    <span>Codes</span>
                    <span class="relative">Virtuals <span class="absolute -top-1 -right-1.5 w-1.5 h-1.5 rounded-full bg-red-500"></span></span>
                </div>
            </div>

            {{-- Horizon categories --}}
            <div class="flex gap-2 overflow-x-auto no-scrollbar px-3.5 pb-2">
                <span class="flex-shrink-0 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-[9.5px] text-[var(--text-primary)] font-bold">⚽ Friendly Matches</span>
                <span class="flex-shrink-0 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-[9.5px] text-[var(--text-primary)] font-bold">🌍 World Leagues</span>
                <span class="flex-shrink-0 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-[9.5px] text-[var(--text-primary)] font-bold">🏆 UCL Matches</span>
            </div>
        </div>

        {{-- 🔠 TAB 2: A-Z MENU (SPORTYBET RED SHORTCUTS INTERFACE) --}}
        <div x-show="mobileTab === 'az'" x-transition:enter="transition-smooth" class="bg-[var(--bg-primary)] min-h-screen">
            {{-- Header shortcuts --}}
            <div class="bg-[var(--bg-secondary)] px-4 py-3 flex items-center justify-between text-white font-black border-b border-[var(--border-color)]">
                <span class="text-base font-extrabold uppercase tracking-wide">Shortcuts Menu</span>
                <button @click="mobileTab = 'sports'" class="text-white hover:text-[#00FF88]">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            {{-- Recents row --}}
            <div class="p-4 border-b border-[var(--border-color)] bg-[var(--bg-secondary)]">
                <p class="text-[9.5px] text-[var(--text-secondary)] uppercase tracking-wider font-bold mb-2">Recents</p>
                <div @click="selectSport('basketball')" class="w-14 flex flex-col items-center gap-1 cursor-pointer">
                    <div class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-sm text-[#00FF88]"><i class="fas fa-basketball"></i></div>
                    <span class="text-[9px] text-[var(--text-secondary)]">Basketball</span>
                </div>
            </div>

            {{-- Category selection buttons --}}
            <div class="flex overflow-x-auto no-scrollbar border-b border-[var(--border-color)] bg-[var(--bg-secondary)]">
                <button @click="azSubTab = 'sports'" class="flex-shrink-0 px-4 py-3.5 text-[10.5px] font-black uppercase border-b-2" :class="azSubTab === 'sports' ? 'text-[#00FF88] border-[#00FF88]' : 'text-[var(--text-secondary)] border-transparent'">Sports</button>
                <button @click="azSubTab = 'games'" class="flex-shrink-0 px-4 py-3.5 text-[10.5px] font-black uppercase border-b-2" :class="azSubTab === 'games' ? 'text-[#00FF88] border-[#00FF88]' : 'text-[var(--text-secondary)] border-transparent'">Games</button>
                <button @click="azSubTab = 'virtuals'" class="flex-shrink-0 px-4 py-3.5 text-[10.5px] font-black uppercase border-b-2" :class="azSubTab === 'virtuals' ? 'text-[#00FF88] border-[#00FF88]' : 'text-[var(--text-secondary)] border-transparent'">Virtuals</button>
                <button @click="azSubTab = 'media'" class="flex-shrink-0 px-4 py-3.5 text-[10.5px] font-black uppercase border-b-2" :class="azSubTab === 'media' ? 'text-[#00FF88] border-[#00FF88]' : 'text-[var(--text-secondary)] border-transparent'">Media</button>
                <button @click="azSubTab = 'numbers'" class="flex-shrink-0 px-4 py-3.5 text-[10.5px] font-black uppercase border-b-2" :class="azSubTab === 'numbers' ? 'text-[#00FF88] border-[#00FF88]' : 'text-[var(--text-secondary)] border-transparent'">Numbers</button>
            </div>

            {{-- Grid listing for Sports --}}
            <div x-show="azSubTab === 'sports'" class="p-4 space-y-4">
                <p class="text-[9.5px] text-[var(--text-secondary)] uppercase tracking-wider font-bold">Sports Grid</p>
                <div class="grid grid-cols-5 gap-y-5 gap-x-2 text-center text-white">
                    <div @click="selectSport('all')" class="flex flex-col items-center gap-1.5 cursor-pointer">
                        <div class="w-9 h-9 rounded-full bg-white/5 flex items-center justify-center text-xs"><i class="fas fa-futbol"></i></div>
                        <span class="text-[9px] text-white leading-tight">All Sports</span>
                    </div>
                    <div @click="selectSport('live')" class="flex flex-col items-center gap-1.5 cursor-pointer">
                        <div class="w-9 h-9 rounded-full bg-white/5 flex items-center justify-center text-xs text-[#00E5FF]"><i class="fas fa-tower-broadcast"></i></div>
                        <span class="text-[9px] text-white leading-tight">Live</span>
                    </div>
                    <div @click="selectSport('jackpot')" class="flex flex-col items-center gap-1.5 cursor-pointer">
                        <div class="w-9 h-9 rounded-full bg-white/5 flex items-center justify-center text-xs text-yellow-500"><i class="fas fa-trophy"></i></div>
                        <span class="text-[9px] text-white leading-tight">Jackpot</span>
                    </div>
                    <div @click="selectSport('basketball')" class="flex flex-col items-center gap-1.5 cursor-pointer">
                        <div class="w-9 h-9 rounded-full bg-white/5 flex items-center justify-center text-xs"><i class="fas fa-basketball-ball"></i></div>
                        <span class="text-[9px] text-white leading-tight">Basketball</span>
                    </div>
                    <div @click="selectSport('tennis')" class="flex flex-col items-center gap-1.5 cursor-pointer">
                        <div class="w-9 h-9 rounded-full bg-white/5 flex items-center justify-center text-xs"><i class="fas fa-table-tennis"></i></div>
                        <span class="text-[9px] text-white leading-tight">Tennis</span>
                    </div>
                    <div @click="selectSport('table-tennis')" class="flex flex-col items-center gap-1.5 cursor-pointer">
                        <div class="w-9 h-9 rounded-full bg-white/5 flex items-center justify-center text-xs"><i class="fas fa-ping-pong-paddle-ball"></i></div>
                        <span class="text-[9px] text-white leading-tight">Table Tennis</span>
                    </div>
                    <div @click="selectSport('american-football')" class="flex flex-col items-center gap-1.5 cursor-pointer">
                        <div class="w-9 h-9 rounded-full bg-white/5 flex items-center justify-center text-xs"><i class="fas fa-football"></i></div>
                        <span class="text-[9px] text-white leading-tight">Am. Football</span>
                    </div>
                    <div @click="selectSport('hockey')" class="flex flex-col items-center gap-1.5 cursor-pointer">
                        <div class="w-9 h-9 rounded-full bg-white/5 flex items-center justify-center text-xs"><i class="fas fa-hockey-puck"></i></div>
                        <span class="text-[9px] text-white leading-tight">Ice Hockey</span>
                    </div>
                    <div @click="selectSport('volleyball')" class="flex flex-col items-center gap-1.5 cursor-pointer">
                        <div class="w-9 h-9 rounded-full bg-white/5 flex items-center justify-center text-xs"><i class="fas fa-volleyball"></i></div>
                        <span class="text-[9px] text-white leading-tight">Volleyball</span>
                    </div>
                    <div @click="selectSport('cricket')" class="flex flex-col items-center gap-1.5 cursor-pointer">
                        <div class="w-9 h-9 rounded-full bg-white/5 flex items-center justify-center text-xs"><i class="fas fa-baseball"></i></div>
                        <span class="text-[9px] text-white leading-tight">Cricket</span>
                    </div>
                </div>
            </div>

            {{-- Games Grid List --}}
            <div x-show="azSubTab === 'games' || azSubTab === 'sports'" class="p-4 space-y-4 border-t border-[var(--border-color)] bg-[var(--bg-secondary)]/30">
                <p class="text-[9.5px] text-[var(--text-secondary)] uppercase tracking-wider font-bold">Games Hub</p>
                <div class="grid grid-cols-5 gap-y-5 gap-x-2 text-center text-white">
                    <div @click="mobileTab = 'games'" class="flex flex-col items-center gap-1.5 cursor-pointer">
                        <div class="w-9 h-9 rounded-full bg-white/5 flex items-center justify-center text-xs text-yellow-500"><i class="fas fa-plane"></i></div>
                        <span class="text-[9px] text-white leading-tight">Aviator</span>
                    </div>
                    <div @click="mobileTab = 'games'" class="flex flex-col items-center gap-1.5 cursor-pointer">
                        <div class="w-9 h-9 rounded-full bg-white/5 flex items-center justify-center text-xs text-cyan-400"><i class="fas fa-robot"></i></div>
                        <span class="text-[9px] text-white leading-tight">AutoBet</span>
                    </div>
                    <div @click="mobileTab = 'games'" class="flex flex-col items-center gap-1.5 cursor-pointer">
                        <div class="w-9 h-9 rounded-full bg-white/5 flex items-center justify-center text-xs text-yellow-400"><i class="fas fa-circle-nodes"></i></div>
                        <span class="text-[9px] text-white leading-tight">Lucky Wheel</span>
                    </div>
                </div>
            </div>

            {{-- Other subtabs placeholder --}}
            <div x-show="azSubTab !== 'sports' && azSubTab !== 'games'" class="p-8 text-center text-xs text-[var(--text-secondary)] space-y-2">
                <i class="fas fa-cube text-2xl text-[#00FF88] animate-pulse"></i>
                <p>New content arriving soon for <span class="text-white font-bold" x-text="azSubTab.toUpperCase()"></span> tab.</p>
            </div>
        </div>

        {{-- 🎮 TAB 3: GAMES HUB --}}
        <div x-show="mobileTab === 'games'" x-transition:enter="transition-smooth" class="p-4 space-y-4">
            <h2 class="text-sm font-black text-white uppercase tracking-wider flex items-center gap-2">
                <i class="fas fa-gamepad text-[#00FF88]"></i> Casino Games
            </h2>
            <div class="grid grid-cols-2 gap-3">
                <div class="card-premium-mobile p-3 bg-white/[0.01] border border-[var(--border-color)]">
                    <div class="h-20 rounded bg-gradient-to-br from-[#FF3366]/20 to-[var(--bg-secondary)] flex items-center justify-center text-white"><i class="fas fa-plane text-2xl text-[#FF3366]"></i></div>
                    <h4 class="text-xs font-bold mt-2 text-white">Aviator Crash</h4>
                </div>
                <div class="card-premium-mobile p-3 bg-white/[0.01] border border-[var(--border-color)]">
                    <div class="h-20 rounded bg-gradient-to-br from-yellow-500/20 to-[var(--bg-secondary)] flex items-center justify-center text-white"><i class="fas fa-circle-nodes text-2xl text-yellow-500"></i></div>
                    <h4 class="text-xs font-bold mt-2 text-white">Lucky Draw</h4>
                </div>
            </div>
        </div>

        {{-- 🎟 TAB 4: OPEN BETS --}}
        <div x-show="mobileTab === 'betslip'" x-transition:enter="transition-smooth" class="space-y-4">
            {{-- Top Info Bar --}}
            <div class="bg-[var(--bg-secondary)] border-b border-[var(--border-color)] px-3.5 py-2.5 flex items-center justify-between text-white text-xs select-none">
                <span class="font-bold flex items-center gap-1.5"><i class="fas fa-question-circle text-[#00FF88]"></i> How to Cashout?</span>
                <span class="font-mono font-black text-[#00FF88]" x-text="'{{ $currencyCode }} ' + Number(walletBalance).toFixed(2)"></span>
            </div>

            {{-- Open Bets / Bet History switcher tabs --}}
            <div class="grid grid-cols-2 gap-0.5 bg-[var(--bg-secondary)] border-b border-[var(--border-color)] p-1">
                <button @click="betslipSubTab = 'slip'" class="py-2.5 text-[10.5px] font-black uppercase text-center rounded"
                        :class="betslipSubTab === 'slip' ? 'bg-[var(--input-bg)] text-[#00FF88]' : 'text-[var(--text-secondary)]'">
                    Open Bets
                </button>
                <button @click="betslipSubTab = 'bets'" class="py-2.5 text-[10.5px] font-black uppercase text-center rounded"
                        :class="betslipSubTab === 'bets' ? 'bg-[var(--input-bg)] text-[#00FF88]' : 'text-[var(--text-secondary)]'">
                    Bet History
                </button>
            </div>

            <div class="p-4 space-y-4">
                {{-- If guest, ask to Log In exactly like screenshot --}}
                @guest
                    <div class="p-6 text-center border border-[var(--border-color)] rounded-xl bg-[var(--bg-secondary)] space-y-3">
                        <p class="text-xs text-[var(--text-secondary)] font-semibold">Please Log In to see your Open Bets and Cashout Bets</p>
                        <a href="{{ url('/login') }}" class="inline-block px-6 py-2.5 rounded border border-[#00FF88] text-[#00FF88] hover:bg-[#00FF88] hover:text-[#050816] font-bold text-xs transition-colors uppercase tracking-wider">Login</a>
                    </div>
                @endguest

                {{-- Betslip Selections list if logged in --}}
                @auth
                    <div x-show="betslipSubTab === 'slip'" class="space-y-3">
                        <template x-for="item in $store.betslip.selections" :key="item.match">
                            <div class="p-3.5 card-premium-mobile bg-[var(--bg-secondary)] border border-[var(--border-color)] relative">
                                <button @click="$store.betslip.remove(item.match)" class="absolute top-2.5 right-2.5 text-[#FF3366] text-xs"><i class="fas fa-trash"></i></button>
                                <p class="text-xs font-black text-white" x-text="item.match"></p>
                                <p class="text-[10.5px] text-[#00FF88] font-black mt-1" x-text="'Pick: ' + item.selection + ' @' + item.odd"></p>
                            </div>
                        </template>
                        <div x-show="$store.betslip.selections.length > 0" class="space-y-3 pt-2">
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-[var(--text-secondary)]">Wager stake:</span>
                                <input type="number" x-model="$store.betslip.stake" class="w-24 p-1.5 rounded border border-[var(--border-color)] bg-black/25 text-xs text-white text-right font-mono font-bold">
                            </div>
                            <button @click="placeWager()" class="w-full py-3 bg-[#00FF88] text-[#050816] font-black rounded uppercase text-xs">Place Wager</button>
                        </div>
                        <div x-show="$store.betslip.selections.length === 0" class="text-center py-6 text-xs text-[var(--text-secondary)]">Your betslip is empty. Add odds from matches.</div>
                    </div>

                    {{-- Bet History list --}}
                    <div x-show="betslipSubTab === 'bets'" class="space-y-3">
                        <template x-for="bet in getBetsList()" :key="bet.id">
                            <div class="p-3 card-premium-mobile bg-[var(--bg-secondary)] border border-[var(--border-color)]">
                                <div class="flex justify-between text-[10px] text-[var(--text-secondary)] mb-2">
                                    <span x-text="'Slip: ' + bet.code"></span>
                                    <span class="uppercase font-bold text-yellow-500" x-text="bet.status"></span>
                                </div>
                                <template x-for="sel in bet.selections" :key="sel.match">
                                    <div class="text-xs text-white" x-text="'⚽ ' + sel.match + ' - ' + sel.selection"></div>
                                </template>
                                <div class="flex justify-between items-center mt-3 pt-2 border-t border-[var(--border-color)]">
                                    <span class="text-[10px] text-[var(--text-secondary)]" x-text="'Stake: {{ $navSymbol }}' + bet.stake"></span>
                                    <button @click="cashOutBet(bet.id, bet.cashout)" class="bg-yellow-500 text-black font-bold text-[9px] px-2 py-1 rounded uppercase">Cash out {{ $navSymbol }}<span x-text="bet.cashout"></span></button>
                                </div>
                            </div>
                        </template>
                    </div>
                @endauth

                {{-- Recommended Football Codes Section --}}
                <div class="space-y-3 pt-2">
                    <div class="flex justify-between items-center">
                        <h3 class="text-xs font-black text-white flex items-center gap-1.5 uppercase"><i class="fas fa-bookmark text-[#00FF88]"></i> Recommended Football Codes</h3>
                        <i class="fas fa-chevron-up text-[10px] text-[var(--text-secondary)]"></i>
                    </div>

                    <div class="p-3.5 rounded-lg border border-[var(--border-color)] bg-[var(--bg-secondary)] space-y-3">
                        <div class="flex justify-between text-[10px] text-[var(--text-secondary)] font-bold">
                            <span class="text-white text-xs">RVMQ8M</span>
                            <span>Folds: <span class="text-white">4</span></span>
                            <span>Odds: <span class="text-yellow-400 font-mono">9,149.40</span></span>
                        </div>
                        <div class="space-y-2 border-t border-[var(--border-color)] pt-2 text-[11px] text-white">
                            <div class="flex justify-between">
                                <span>⚽ 4:0 Correct Score | France vs Sweden</span>
                                <span class="font-mono text-[10px] text-[var(--text-secondary)]">@13.00</span>
                            </div>
                            <div class="flex justify-between">
                                <span>⚽ 3:0 Correct Score | England vs Congo DR</span>
                                <span class="font-mono text-[10px] text-[var(--text-secondary)]">@6.90</span>
                            </div>
                            <div class="flex justify-between">
                                <span>⚽ 2:1 Correct Score | Spain vs Austria</span>
                                <span class="font-mono text-[10px] text-[var(--text-secondary)]">@8.90</span>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 pt-1">
                            <button class="py-2 rounded bg-white/5 border border-white/10 text-white font-bold text-[10.5px] uppercase"><i class="fas fa-share-nodes"></i> Share</button>
                            <button @click="$store.betslip.add('France vs Sweden', 'France 4:0', 13.0); $store.betslip.add('England vs Congo DR', 'England 3:0', 6.9); $store.betslip.add('Spain vs Austria', 'Spain 2:1', 8.9); mobileTab = 'betslip'; betslipSubTab = 'slip';" 
                                    class="py-2 rounded bg-[#00FF88] text-[#050816] font-black text-[10.5px] uppercase haptic-pulse">Add to Betslip</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 👤 TAB 5: ME PROFILE (SPORTYBET STYLE) --}}
        <div x-show="mobileTab === 'me'" x-transition:enter="transition-smooth" class="space-y-4">
            
            {{-- Profile card Header --}}
            @auth
                <div class="p-4 bg-[var(--bg-secondary)] border-b border-[var(--border-color)] flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-[#00FF88] to-[#00E5FF] flex items-center justify-center font-black text-[#050816] text-sm">
                            {{ strtoupper(substr($navUser->username, 0, 2)) }}
                        </div>
                        <div class="space-y-1">
                            <h3 class="text-sm font-black text-white flex items-center gap-1" x-text="'{{ $navUser->username }}'"><i class="fas fa-chevron-right text-[10px]"></i></h3>
                            <span class="text-[9px] text-[var(--text-secondary)] uppercase tracking-wider font-bold">Loyalty Tier: VIP Level 1</span>
                        </div>
                    </div>
                    <button class="text-white hover:text-[#00FF88]"><i class="fas fa-cog text-base"></i></button>
                </div>

                {{-- Balance container section --}}
                <div class="mx-3.5 p-4 rounded-lg bg-[var(--bg-secondary)] border border-[var(--border-color)] space-y-3">
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-[var(--text-secondary)]">Total Balance</span>
                        <div class="flex items-center gap-1.5">
                            <span class="font-mono text-sm font-black text-white" x-text="'{{ $currencyCode }} ' + Number(walletBalance).toFixed(2)"></span>
                            <i class="fas fa-eye text-[var(--text-secondary)] text-[10px]"></i>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3.5 pt-1">
                        <a href="{{ route('wallet.deposit') }}" class="py-2.5 rounded bg-[#00FF88] text-[#050816] font-black text-xs uppercase flex items-center justify-center gap-1.5"><i class="fas fa-wallet"></i> Deposit</a>
                        <a href="{{ route('wallet.withdraw') }}" class="py-2.5 rounded bg-transparent border border-[#00FF88] text-[#00FF88] font-black text-xs uppercase flex items-center justify-center gap-1.5"><i class="fas fa-hand-holding-dollar"></i> Withdraw</a>
                    </div>
                </div>

                {{-- Loyalty Earn Rewards banner --}}
                <div class="mx-3.5 p-3 rounded bg-gradient-to-r from-[#0F172A] to-[#1E293B] border border-[var(--border-color)] flex justify-between items-center text-xs text-white">
                    <span>👑 Loyalty rewards program (+3 Missions)</span>
                    <span class="font-black text-[#00FF88]">Earn Rewards <i class="fas fa-chevron-right text-[9px]"></i></span>
                </div>

                {{-- Settings card grid --}}
                <div class="mx-3.5 grid grid-cols-3 gap-0.5 bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-lg overflow-hidden text-center text-white py-3">
                    <div @click="mobileTab = 'betslip'; betslipSubTab = 'bets';" class="flex flex-col items-center gap-1.5 cursor-pointer">
                        <i class="fas fa-file-invoice text-red-500 text-lg"></i>
                        <span class="text-[9px] text-[var(--text-secondary)]">Bet History</span>
                    </div>
                    <a href="{{ route('wallet.history') }}" class="flex flex-col items-center gap-1.5 cursor-pointer">
                        <i class="fas fa-receipt text-cyan-400 text-lg"></i>
                        <span class="text-[9px] text-[var(--text-secondary)]">Transactions</span>
                    </a>
                    <div @click="activeMeSubSection = 'vip'" class="flex flex-col items-center gap-1.5 cursor-pointer">
                        <i class="fas fa-gift text-yellow-500 text-lg"></i>
                        <span class="text-[9px] text-[var(--text-secondary)]">Gifts (0)</span>
                    </div>
                </div>

                {{-- Menu List rows --}}
                <div class="space-y-0.5 text-xs text-white bg-[var(--bg-secondary)] border-y border-[var(--border-color)]">
                    <div class="flex justify-between items-center p-3.5 cursor-pointer border-b border-white/[0.02]">
                        <span class="flex items-center gap-2.5"><i class="fas fa-fire text-[#FF3366] w-4"></i> Daily Streak</span>
                        <i class="fas fa-chevron-right text-[10px] text-[var(--text-secondary)]"></i>
                    </div>
                    <div @click="activeMeSubSection = 'support'" class="flex justify-between items-center p-3.5 cursor-pointer border-b border-white/[0.02]">
                        <span class="flex items-center gap-2.5"><i class="fas fa-headset text-cyan-400 w-4"></i> Customer Service</span>
                        <span class="text-[9.5px] text-[var(--text-secondary)]">Online 24/7 <i class="fas fa-chevron-right text-[8px]"></i></span>
                    </div>
                    <div @click="activeMeSubSection = 'theme'" class="flex justify-between items-center p-3.5 cursor-pointer">
                        <span class="flex items-center gap-2.5"><i class="fas fa-palette text-yellow-500 w-4"></i> Appearance Theme Settings</span>
                        <i class="fas fa-chevron-right text-[10px] text-[var(--text-secondary)]"></i>
                    </div>
                </div>



                {{-- Theme Selection Settings --}}
                <div x-show="activeMeSubSection === 'theme'" class="p-4 bg-[var(--bg-secondary)] border border-[var(--border-color)] space-y-4">
                    <div class="flex justify-between items-center text-xs">
                        <button @click="activeMeSubSection = 'main'" class="text-[#00FF88] font-bold uppercase"><i class="fas fa-arrow-left"></i> Back</button>
                        <span class="font-bold text-white">Select Appearance Theme</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 bg-black/25 p-1 rounded-lg">
                        <button @click="setAppTheme('light')" class="py-2 text-[10px] font-bold rounded uppercase" :class="themeMode === 'light' ? 'bg-[#00FF88] text-[#050816] font-extrabold' : 'text-[var(--text-secondary)]'">Light</button>
                        <button @click="setAppTheme('dark')" class="py-2 text-[10px] font-bold rounded uppercase" :class="themeMode === 'dark' ? 'bg-[#00FF88] text-[#050816] font-extrabold' : 'text-[var(--text-secondary)]'">Dark</button>
                        <button @click="setAppTheme('system')" class="py-2 text-[10px] font-bold rounded uppercase" :class="themeMode === 'system' ? 'bg-[#00FF88] text-[#050816] font-extrabold' : 'text-[var(--text-secondary)]'">System</button>
                    </div>
                </div>

                {{-- VIP / Gifts Section --}}
                <div x-show="activeMeSubSection === 'vip'" class="p-4 bg-[var(--bg-secondary)] border border-[var(--border-color)] space-y-4">
                    <div class="flex justify-between items-center text-xs">
                        <button @click="activeMeSubSection = 'main'" class="text-[#00FF88] font-bold uppercase"><i class="fas fa-arrow-left"></i> Back</button>
                        <span class="font-bold text-white">Gifts & Rewards</span>
                    </div>
                    <div class="space-y-3">
                        <div class="p-3.5 rounded-lg border border-[var(--border-color)] bg-black/25 flex justify-between items-center">
                            <div class="space-y-1">
                                <p class="text-xs font-black text-white">{{ $navSymbol }}5,000 Free Bet Code</p>
                                <p class="text-[9px] text-[var(--text-secondary)]">Valid on all sports combo wagers</p>
                            </div>
                            <button @click="walletBalance += 5000; alert('{{ $navSymbol }}5,000 Free Bet claimed successfully!'); activeMeSubSection = 'main'" class="bg-[#00FF88] text-[#050816] font-black text-[9px] px-3 py-1.5 rounded uppercase tracking-wider">Claim</button>
                        </div>
                        <div class="p-3.5 rounded-lg border border-[var(--border-color)] bg-black/25 flex justify-between items-center opacity-70">
                            <div class="space-y-1">
                                <p class="text-xs font-black text-white">100% Casino Match Bonus</p>
                                <p class="text-[9px] text-[var(--text-secondary)]">Expires in 4 days</p>
                            </div>
                            <span class="text-[9px] font-bold text-white/50 uppercase">Locked</span>
                        </div>
                    </div>
                </div>

                {{-- Support / Customer Service Section --}}
                <div x-show="activeMeSubSection === 'support'" class="p-4 bg-[var(--bg-secondary)] border border-[var(--border-color)] space-y-4">
                    <div class="flex justify-between items-center text-xs">
                        <button @click="activeMeSubSection = 'main'" class="text-[#00FF88] font-bold uppercase"><i class="fas fa-arrow-left"></i> Back</button>
                        <span class="font-bold text-white">Customer Support</span>
                    </div>
                    <div class="p-4 rounded-lg bg-black/25 border border-[var(--border-color)] space-y-3 text-center">
                        <i class="fas fa-headset text-3xl text-[#00FF88] animate-bounce-subtle"></i>
                        <h4 class="text-xs font-bold text-white">How can we help you?</h4>
                        <p class="text-[10px] text-[var(--text-secondary)]">Our support agents are online 24/7 to resolve payouts, stakes, and account limits.</p>
                        <div class="space-y-2 pt-2">
                            <a href="mailto:support@segyricbet.com" class="block w-full py-2.5 rounded bg-white/5 border border-white/10 text-white font-bold text-[10px] uppercase">Email Support</a>
                            <button @click="alert('Connecting to Live Agent chat...')" class="w-full py-2.5 rounded bg-[#00FF88] text-[#050816] font-black text-[10px] uppercase">Start Live Chat</button>
                        </div>
                    </div>
                </div>

                {{-- Log Out button --}}
                <div class="p-4">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full py-3 rounded bg-white/5 border border-white/10 text-[#FF3366] font-bold text-xs uppercase text-center">Logout account</button>
                    </form>
                </div>
            @else
                <div class="p-10 text-center space-y-4">
                    <p class="text-xs text-[var(--text-secondary)]">Please log in to manage your account dashboard profile.</p>
                    <a href="{{ route('login') }}" class="inline-block px-6 py-2.5 bg-[#00FF88] text-[#050816] font-black rounded uppercase text-xs shadow-md hover:bg-[#00cc6a]">Log In</a>
                </div>
            @endauth
        </div>

    </main>

    {{-- ==================== FLOATING BETSLIP GREEN FAB (SPORTY STYLE) ==================== --}}
    <div class="fixed bottom-20 right-4 z-[98] pointer-events-auto">
        <button @click="mobileTab = 'betslip'; betslipSubTab = 'slip'" 
                class="w-12 h-12 rounded-full bg-[#00FF88] text-[#050816] flex items-center justify-center shadow-lg relative hover:scale-105 active:scale-95 transition-transform">
            <i class="fas fa-ticket-alt text-base"></i>
            <span class="absolute -top-1 -right-1 bg-[#FF3366] text-white text-[8px] font-black w-4.5 h-4.5 rounded-full flex items-center justify-center shadow-md ring-2 ring-black"
                  x-text="$store.betslip.selections.length"></span>
        </button>
    </div>

    {{-- ==================== MOBILE FLOATING NAV DOCK (SPORTY STYLE BLACK BAR) ==================== --}}
    <div class="fixed bottom-0 left-0 right-0 z-[99] select-none bg-black border-t border-[var(--border-color)] shadow-2xl pointer-events-auto pb-[env(safe-area-inset-bottom)]">
        <nav class="h-[55px] flex items-center justify-around px-2">
            
            {{-- Tab 1: Sport --}}
            <button @click="mobileTab = 'sports'" class="flex-1 flex flex-col items-center justify-center h-full relative"
                    :class="mobileTab === 'sports' ? 'text-[#00FF88]' : 'text-[var(--text-secondary)]'">
                <i class="fas fa-futbol text-lg"></i>
                <span class="text-[8px] font-bold mt-1">Sports</span>
                <div class="absolute bottom-0 left-4 right-4 h-0.5 bg-[#00FF88]" x-show="mobileTab === 'sports'"></div>
            </button>

            {{-- Tab 2: AZ Shortcuts --}}
            <button @click="mobileTab = 'az'" class="flex-1 flex flex-col items-center justify-center h-full relative"
                    :class="mobileTab === 'az' ? 'text-[#00FF88]' : 'text-[var(--text-secondary)]'">
                <i class="fas fa-bars text-lg"></i>
                <span class="text-[8px] font-bold mt-1">AZ Menu</span>
                <div class="absolute bottom-0 left-4 right-4 h-0.5 bg-[#00FF88]" x-show="mobileTab === 'az'"></div>
            </button>

            {{-- Tab 3: Games --}}
            <button @click="mobileTab = 'games'" class="flex-1 flex flex-col items-center justify-center h-full relative"
                    :class="mobileTab === 'games' ? 'text-[#00FF88]' : 'text-[var(--text-secondary)]'">
                <i class="fas fa-gamepad text-lg"></i>
                <span class="text-[8px] font-bold mt-1">Games</span>
                <div class="absolute bottom-0 left-4 right-4 h-0.5 bg-[#00FF88]" x-show="mobileTab === 'games'"></div>
            </button>

            {{-- Tab 4: Open Bets --}}
            <button @click="mobileTab = 'betslip'; betslipSubTab = 'bets'" class="flex-1 flex flex-col items-center justify-center h-full relative"
                    :class="mobileTab === 'betslip' ? 'text-[#00FF88]' : 'text-[var(--text-secondary)]'">
                <i class="fas fa-receipt text-lg"></i>
                <span class="text-[8px] font-bold mt-1">Open Bets</span>
                <div class="absolute bottom-0 left-4 right-4 h-0.5 bg-[#00FF88]" x-show="mobileTab === 'betslip'"></div>
            </button>

            {{-- Tab 5: Me --}}
            <button @click="mobileTab = 'me'" class="flex-1 flex flex-col items-center justify-center h-full relative"
                    :class="mobileTab === 'me' ? 'text-[#00FF88]' : 'text-[var(--text-secondary)]'">
                <div class="relative">
                    <i class="fas fa-user-circle text-lg"></i>
                    <span class="absolute -top-0.5 -right-0.5 w-1.5 h-1.5 rounded-full bg-[#FF3366]"></span>
                </div>
                <span class="text-[8px] font-bold mt-1">Me</span>
                <div class="absolute bottom-0 left-4 right-4 h-0.5 bg-[#00FF88]" x-show="mobileTab === 'me'"></div>
            </button>

        </nav>
    </div>

</div>

<script>
const initThemeStore = () => {
    if (window.Alpine && !Alpine.store('theme')) {
        Alpine.store('theme', {
            mode: localStorage.getItem('segyric_theme') || 'dark',
            init() { this.apply(); },
            setMode(mode) {
                this.mode = mode;
                localStorage.setItem('segyric_theme', mode);
                this.apply();
            },
            apply() {
                let target = this.mode;
                if (this.mode === 'system') {
                    target = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
                if (target === 'light') {
                    document.documentElement.classList.add('light-mode');
                } else {
                    document.documentElement.classList.remove('light-mode');
                }
            }
        });
    }
};

if (window.Alpine) {
    initThemeStore();
} else {
    document.addEventListener('alpine:init', initThemeStore);
}

window.mobileNavComponent = () => ({
        mobileTab: 'sports',
        betslipSubTab: 'slip', 
        betsHistoryFilter: 'active',
        activeSlide: 0,
        sportsFilter: 'all',
        searchQuery: '',
        favorites: ['Football', 'Basketball', 'Esports'],
        sports: @json($navFinalSports),
        liveMatches: @json($rawLiveMatches),
        openDropdown: null,
        balanceDropdownOpen: false,

        // Subtabs for shortcuts menu
        azSubTab: 'sports',

        // Profile simulated info
        walletBalance: parseFloat('{{ $navBalance }}') || 10500.00,
        themeMode: localStorage.getItem('segyric_theme') || 'dark',
        depositAmount: 500,
        withdrawAmount: 500,
        depositMethod: 'card',
        allMethods: [
            { slug: 'card', name: 'Card', icon: 'fa-credit-card', icon_prefix: 'fas', device_check: null },
            { slug: 'transfer', name: 'Bank Transfer', icon: 'fa-building-columns', icon_prefix: 'fas', device_check: null },
            { slug: 'ussd', name: 'USSD', icon: 'fa-mobile-screen-button', icon_prefix: 'fas', device_check: null },
            { slug: 'crypto', name: 'Crypto', icon: 'fa-bitcoin-sign', icon_prefix: 'fas', device_check: null }
        ],
        deviceChecks: {},
        deviceCapabilities: { applePay: true, googlePay: true },
        depositStep: 'amount',
        depositLoading: false,
        depositMsg: '',
        depositError: false,
        withdrawLoading: false,
        withdrawMsg: '',
        withdrawError: false,
        activeMeSubSection: 'main',

        // Local wagers state
        myBets: JSON.parse(localStorage.getItem('segyric_my_bets')) || [
            {
                id: 101,
                code: 'B92X1A',
                status: 'pending',
                stake: 500,
                winnings: 1850.00,
                cashout: 420.00,
                selections: [{ match: 'Arsenal vs Chelsea', selection: 'Home', odd: 1.95 }]
            },
            {
                id: 102,
                code: 'L38A4B',
                status: 'won',
                stake: 1000,
                winnings: 3400.00,
                cashout: 0,
                selections: [{ match: 'Real Madrid vs Man City', selection: 'Draw', odd: 3.40 }]
            }
        ],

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
                const res = await fetch('{{ route("api.payment-methods", [], false) }}?device=mobile', {
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
                });
                if (res.ok) {
                    const data = await res.json();
                    this.allMethods = data.all || [];
                    this.deviceChecks = data.device_checks || {};
                    if (this.allMethods.length > 0) {
                        const first = this.allMethods.find(m => !m.device_check || this.deviceCapabilities[m.device_check]);
                        if (first) {
                            this.depositMethod = first.slug;
                        }
                    }
                }
            } catch(err) {
                console.error('[Segyric Mobile] API error:', err);
            }

            // Apply carousel auto slides
            setInterval(() => {
                this.activeSlide = (this.activeSlide + 1) % 2;
            }, 5500);

            // Track theme selection
            this.$watch('themeMode', val => {
                Alpine.store('theme').setMode(val);
            });

            // Track active subsection to reset deposit steps
            this.$watch('activeMeSubSection', val => {
                if (val === 'deposit') {
                    this.depositStep = 'amount';
                    this.depositMsg = '';
                    this.depositError = false;
                }
            });

            // Reset Me subsection when switching to Me tab from another tab
            this.$watch('mobileTab', (newTab, oldTab) => {
                if (newTab === 'me' && oldTab !== 'me') {
                    this.activeMeSubSection = 'main';
                }
                // Scroll content area to top on tab change
                this.$nextTick(() => {
                    const main = this.$el.querySelector('main');
                    if (main) main.scrollTop = 0;
                });
            });

            // Listen for quick nav tab selection events
            window.addEventListener('set-mobile-tab', (e) => {
                const targetTab = e.detail;
                if (targetTab === 'home' || targetTab === 'sports') {
                    this.mobileTab = 'sports';
                } else if (targetTab === 'az' || targetTab === 'games' || targetTab === 'betslip' || targetTab === 'me') {
                    this.mobileTab = targetTab;
                }
            });

            window.addEventListener('set-me-subsection', (e) => {
                this.activeMeSubSection = e.detail;
            });

            // Listen for sports filtering events
            window.addEventListener('change-sport-filter', (e) => {
                const detail = e.detail;
                if (typeof detail === 'object' && detail !== null) {
                    if (detail.sport) {
                        this.sportsFilter = detail.sport;
                    }
                    if (detail.status === 'live') {
                        this.sportsFilter = 'live';
                    }
                } else if (typeof detail === 'string') {
                    if (detail === 'all-sports' || detail === 'all') {
                        this.sportsFilter = 'all';
                    } else if (detail === 'live') {
                        this.sportsFilter = 'live';
                    } else {
                        this.sportsFilter = detail;
                    }
                }
                // Make sure we are on the sports tab to see the filtered list
                this.mobileTab = 'sports';
            });

            if (window.location.pathname.includes('/wallet/deposit') || window.location.pathname.includes('/wallet/withdraw')) {
                this.mobileTab = 'page';
            }
        },

        filteredMatches() {
            if (this.sportsFilter === 'all') {
                return this.liveMatches;
            }
            if (this.sportsFilter === 'live') {
                return this.liveMatches.filter(m => m.status === 'live');
            }
            return this.liveMatches.filter(m => m.sport === this.sportsFilter);
        },

        toggleFavorite(sportName) {
            if (this.favorites.includes(sportName)) {
                this.favorites = this.favorites.filter(x => x !== sportName);
            } else {
                this.favorites.push(sportName);
            }
        },

        toggleDropdown(sportKey) {
            this.openDropdown = (this.openDropdown === sportKey) ? null : sportKey;
        },

        filteredSports() {
            var query = this.searchQuery.toLowerCase();
            return this.sports.filter(function(sport) {
                return sport.name.toLowerCase().indexOf(query) !== -1;
            });
        },

        favoriteSports() {
            var self = this;
            return this.sports.filter(function(sport) {
                return self.favorites.indexOf(sport.name) !== -1;
            });
        },

        selectSport(sportKey) {
            this.sportsFilter = sportKey;
            this.mobileTab = 'sports';
        },

        selectSportWithLeague(sportKey, leagueName) {
            this.sportsFilter = sportKey;
            this.mobileTab = 'sports';
            window.dispatchEvent(new CustomEvent('change-sport-filter', { detail: { sport: sportKey, league: leagueName } }));
        },

        addToBetslip(match, selection, odd) {
            this.$store.betslip.add(match, selection, odd);
        },

        hasSelection(match, selection) {
            const list = this.$store.betslip.selections;
            return list.some(x => x.match === match && x.selection === selection);
        },

        placeWager() {
            const stakeVal = parseFloat(this.$store.betslip.stake);
            if (isNaN(stakeVal) || stakeVal <= 0) {
                alert('Please check wager stake amount.');
                return;
            }
            if (this.walletBalance < stakeVal) {
                alert('Insufficient wallet balance to place this bet.');
                return;
            }

            this.walletBalance -= stakeVal;

            const code = Math.random().toString(36).substring(2, 8).toUpperCase();
            const odds = parseFloat(this.$store.betslip.totalOdds());
            const winnings = parseFloat(this.$store.betslip.returns());

            const newBet = {
                id: Date.now(),
                code: code,
                status: 'pending',
                stake: stakeVal,
                winnings: winnings,
                cashout: Math.floor(stakeVal * 0.85),
                selections: JSON.parse(JSON.stringify(this.$store.betslip.selections))
            };

            this.myBets.unshift(newBet);
            localStorage.setItem('segyric_my_bets', JSON.stringify(this.myBets));

            this.$store.betslip.clear();

            alert('Wager placed successfully! Track your slip in My Bets.');
            this.betslipSubTab = 'bets';
            this.betsHistoryFilter = 'active';
        },

        getBetsList() {
            return this.myBets.filter(b => {
                if (this.betsHistoryFilter === 'active') {
                    return b.status === 'pending';
                } else {
                    return b.status === 'won' || b.status === 'lost';
                }
            });
        },

        cashOutBet(betId, amount) {
            this.walletBalance += amount;
            this.myBets = this.myBets.map(b => {
                if (b.id === betId) {
                    b.status = 'lost'; 
                    b.cashout = 0;
                }
                return b;
            });
            localStorage.setItem('segyric_my_bets', JSON.stringify(this.myBets));
            alert('Bet cashed out successfully for {{ $navSymbol }}' + amount);
        },

        setAppTheme(mode) {
            this.themeMode = mode;
        },


});
</script>