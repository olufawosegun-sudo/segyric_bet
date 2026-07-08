{{-- ============================================================ --}}
{{-- SEGYRICBET — Premium Sports Sidebar Navigation               --}}
{{-- ============================================================ --}}

@php
    if (!function_exists('resolveSportMeta')) {
        function resolveSportMeta($sportKeyRaw) {
            $sportKeyRaw = strtolower($sportKeyRaw);
            
            // Extract base name
            $parts = explode('_', $sportKeyRaw);
            $base = $parts[0];
            
            // Unified mapping dictionary
            $mapping = [
                'soccer' => [
                    'name' => 'Football',
                    'key' => 'football',
                    'emoji' => '⚽',
                    'icon' => 'fa-futbol'
                ],
                'football' => [
                    'name' => 'Football',
                    'key' => 'football',
                    'emoji' => '⚽',
                    'icon' => 'fa-futbol'
                ],
                'basketball' => [
                    'name' => 'Basketball',
                    'key' => 'basketball',
                    'emoji' => '🏀',
                    'icon' => 'fa-basketball-ball'
                ],
                'tennis' => [
                    'name' => 'Tennis',
                    'key' => 'tennis',
                    'emoji' => '🎾',
                    'icon' => 'fa-table-tennis'
                ],
                'cricket' => [
                    'name' => 'Cricket',
                    'key' => 'cricket',
                    'emoji' => '🏏',
                    'icon' => 'fa-baseball-ball'
                ],
                'rugby' => [
                    'name' => 'Rugby',
                    'key' => 'rugby',
                    'emoji' => '🏉',
                    'icon' => 'fa-solid fa-rugby-ball'
                ],
                'baseball' => [
                    'name' => 'Baseball',
                    'key' => 'baseball',
                    'emoji' => '⚾',
                    'icon' => 'fa-baseball-ball'
                ],
                'icehockey' => [
                    'name' => 'Ice Hockey',
                    'key' => 'ice-hockey',
                    'emoji' => '🏒',
                    'icon' => 'fa-hockey-puck'
                ],
                'hockey' => [
                    'name' => 'Hockey',
                    'key' => 'ice-hockey',
                    'emoji' => '🏒',
                    'icon' => 'fa-hockey-puck'
                ],
                'americanfootball' => [
                    'name' => 'American Football',
                    'key' => 'american-football',
                    'emoji' => '🏈',
                    'icon' => 'fa-solid fa-football-ball'
                ],
                'golf' => [
                    'name' => 'Golf',
                    'key' => 'golf',
                    'emoji' => '⛳',
                    'icon' => 'fa-golf-ball'
                ],
                'mma' => [
                    'name' => 'MMA',
                    'key' => 'mma',
                    'emoji' => '🥊',
                    'icon' => 'fa-solid fa-fist-raised'
                ],
                'boxing' => [
                    'name' => 'Boxing',
                    'key' => 'boxing',
                    'emoji' => '🥊',
                    'icon' => 'fa-solid fa-fist-raised'
                ],
                'esports' => [
                    'name' => 'Esports',
                    'key' => 'esports',
                    'emoji' => '🎮',
                    'icon' => 'fa-gamepad'
                ],
                'aussierules' => [
                    'name' => 'Aussie Rules',
                    'key' => 'aussie-rules',
                    'emoji' => '🏉',
                    'icon' => 'fa-solid fa-rugby-ball'
                ],
                'rugbyleague' => [
                    'name' => 'Rugby League',
                    'key' => 'rugby-league',
                    'emoji' => '🏉',
                    'icon' => 'fa-solid fa-rugby-ball'
                ],
                'politics' => [
                    'name' => 'Politics',
                    'key' => 'politics',
                    'emoji' => '🏛️',
                    'icon' => 'fa-solid fa-landmark'
                ],
                'tabletennis' => [
                    'name' => 'Table Tennis',
                    'key' => 'table-tennis',
                    'emoji' => '🏓',
                    'icon' => 'fa-table-tennis'
                ],
                'virtualfootball' => [
                    'name' => 'vFootball',
                    'key' => 'virtual-football',
                    'emoji' => '🏟️',
                    'icon' => 'fa-solid fa-desktop'
                ],
                'efootball' => [
                    'name' => 'eFootball',
                    'key' => 'efootball',
                    'emoji' => '🎮',
                    'icon' => 'fa-gamepad'
                ],
                'ebasketball' => [
                    'name' => 'eBasketball',
                    'key' => 'ebasketball',
                    'emoji' => '🎮',
                    'icon' => 'fa-gamepad'
                ],
                'handball' => [
                    'name' => 'Handball',
                    'key' => 'handball',
                    'emoji' => '🤾',
                    'icon' => 'fa-solid fa-hands'
                ],
                'volleyball' => [
                    'name' => 'Volleyball',
                    'key' => 'volleyball',
                    'emoji' => '🏐',
                    'icon' => 'fa-solid fa-volleyball-ball'
                ],
                'darts' => [
                    'name' => 'Darts',
                    'key' => 'darts',
                    'emoji' => '🎯',
                    'icon' => 'fa-solid fa-bullseye'
                ]
            ];

            if (isset($mapping[$base])) {
                return $mapping[$base];
            }
            
            // Dynamic fallback for any other sport key from the API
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

    $sidebarLiveMatches = \Illuminate\Support\Facades\DB::table('live_matches')->get();
    
    // Group matches by the broad sport name parsed from the raw sport_key
    $sportsGroups = [];
    foreach ($sidebarLiveMatches as $match) {
        $meta = resolveSportMeta($match->sport_key);
        $sportKey = $meta['key'];
        
        if (!isset($sportsGroups[$sportKey])) {
            $sportsGroups[$sportKey] = [
                'name' => $meta['name'],
                'key' => $sportKey,
                'icon' => $meta['icon'],
                'emoji' => $meta['emoji'],
                'count' => 0,
                'leagues' => []
            ];
        }
        $sportsGroups[$sportKey]['count']++;
        if (!in_array($match->sport_title, $sportsGroups[$sportKey]['leagues'])) {
            $sportsGroups[$sportKey]['leagues'][] = $match->sport_title;
        }
    }
    
    $finalSports = [];
    foreach ($sportsGroups as $sportKey => $group) {
        // Sort leagues alphabetically
        $leagues = $group['leagues'];
        sort($leagues);
        
        $finalSports[] = [
            'name' => $group['name'],
            'key' => $group['key'],
            'icon' => $group['icon'],
            'emoji' => $group['emoji'],
            'count' => $group['count'],
            'leagues' => $leagues,
            'favorite' => in_array($group['name'], ['Football', 'Basketball', 'Esports']),
        ];
    }
    
    // Sort final sports list alphabetically by name
    usort($finalSports, function($a, $b) {
        return strcasecmp($a['name'], $b['name']);
    });
    
    // Fallback if empty
    if (empty($finalSports)) {
        $finalSports = [
            ['name' => 'Football', 'key' => 'football', 'icon' => 'fa-futbol', 'emoji' => '⚽', 'count' => 0, 'leagues' => [], 'favorite' => true],
            ['name' => 'Basketball', 'key' => 'basketball', 'icon' => 'fa-basketball-ball', 'emoji' => '🏀', 'count' => 0, 'leagues' => [], 'favorite' => true],
            ['name' => 'Tennis', 'key' => 'tennis', 'icon' => 'fa-table-tennis', 'emoji' => '🎾', 'count' => 0, 'leagues' => [], 'favorite' => false],
            ['name' => 'Esports', 'key' => 'esports', 'icon' => 'fa-gamepad', 'emoji' => '🎮', 'count' => 0, 'leagues' => [], 'favorite' => true]
        ];
    }
@endphp

@auth
    @php
        $sidebarUser = auth()->user();
        $sidebarWallet = \Illuminate\Support\Facades\DB::table('wallets')->where('user_id', $sidebarUser->id)->first();
        $sidebarBalance = $sidebarWallet ? ($sidebarWallet->balance + $sidebarWallet->bonus_balance) : 0;
        
        $symbols = [
            'USD' => '$', 'EUR' => '€', 'GBP' => '£', 'NGN' => '₦', 'GHS' => 'GH₵', 'KES' => 'KSh',
            'ZAR' => 'R', 'CAD' => 'C$', 'AUD' => 'A$', 'INR' => '₹', 'JPY' => '¥', 'CNY' => '¥',
            'BRL' => 'R$', 'MXN' => '$', 'ARS' => '$', 'RUB' => '₽', 'TRY' => '₺', 'SAR' => '﷼',
            'AED' => 'د.إ', 'CHF' => 'CHF', 'SGD' => 'S$', 'NZD' => 'NZ$', 'EGP' => 'E£', 'MAD' => 'MAD',
            'UGX' => 'USh', 'TZS' => 'TSh', 'ZMW' => 'ZK', 'RWF' => 'FRw', 'XAF' => 'FCFA', 'XOF' => 'CFA',
            'AOA' => 'Kz', 'MZN' => 'MT', 'BWP' => 'P', 'NAD' => 'N$', 'ZWL' => 'Z$', 'MWK' => 'MK',
            'MGA' => 'Ar', 'MUR' => '₨', 'SCR' => '₨', 'DZD' => 'د.ج', 'TND' => 'د.ت', 'LYD' => 'ل.د',
            'SDG' => 'ج.س.', 'ETB' => 'Br', 'SOS' => 'Sh.So.', 'DJF' => 'Fdj', 'ERN' => 'Nfk',
        ];
        $sidebarSymbol = $symbols[strtoupper($sidebarUser->currency)] ?? $sidebarUser->currency;
    @endphp
@endauth

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('sidebarComponent', () => ({
            searchQuery: '',
            favorites: ['Football', 'Basketball', 'Esports'],
            sports: @json($finalSports),
            openDropdown: null,
            toggleFavorite(sportName) {
                if (this.favorites.includes(sportName)) {
                    this.favorites = this.favorites.filter(function(x) { return x !== sportName; });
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
            }
        }));
    });
</script>
<aside 
    x-data="sidebarComponent"
    class="hidden lg:flex flex-col w-64 min-h-[calc(100vh-5rem)] bg-cosmic-navy/30 border-r border-white/[0.06] flex-shrink-0" 
    id="desktopSidebar"
>

    {{-- User VIP Wallet Card --}}
    @auth
    <div class="p-5 border-b border-white/[0.06]">
        <div class="flex items-center gap-3 mb-4">
            <div class="relative w-10 h-10 rounded-xl bg-gradient-to-br from-accent to-cyber-blue flex items-center justify-center shadow-lg shadow-accent/15">
                <span class="text-sm font-black text-deep-space">{{ strtoupper(substr($sidebarUser->username, 0, 2)) }}</span>
                <span class="absolute -top-1 -right-1 w-3.5 h-3.5 rounded-full bg-gold text-[8px] font-black text-deep-space flex items-center justify-center shadow shadow-black">V3</span>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-white truncate">{{ $sidebarUser->username }}</p>
                <p class="text-[10px] text-text-secondary">VIP Level 3 Operator</p>
            </div>
            <span class="w-2.5 h-2.5 rounded-full bg-accent shadow shadow-accent/50 animate-pulse"></span>
        </div>

        {{-- Balances Quick view panel --}}
        <div class="p-3.5 rounded-xl glass-subtle relative overflow-hidden group">
            <div class="absolute -right-6 -bottom-6 w-16 h-16 bg-accent/[0.06] rounded-full blur-xl group-hover:bg-accent/10 transition-colors"></div>
            <div class="flex items-center justify-between mb-1.5">
                <span class="text-[9px] uppercase tracking-wider text-text-secondary font-bold">TOTAL BALANCE</span>
                <i class="fas fa-eye text-[9px] text-text-secondary hover:text-accent cursor-pointer transition-colors"></i>
            </div>
            <p class="text-lg font-display font-black text-white">
                {{ $sidebarSymbol }}{{ number_format($sidebarBalance, 2) }}
            </p>
            <div class="flex gap-2 mt-3">
                <a href="{{ route('wallet.deposit') }}" class="flex-1 py-1.5 rounded-lg bg-accent text-deep-space text-[10px] font-black uppercase text-center hover:bg-accent-dark transition-colors">
                    Deposit
                </a>
                <a href="{{ route('wallet.withdraw') }}" class="flex-1 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 text-white text-[10px] font-bold uppercase text-center border border-white/10 transition-colors">
                    Withdraw
                </a>
            </div>
        </div>
    </div>
    @endauth

    {{-- Sports Navigation Container --}}
    <div class="flex-1 overflow-y-auto px-4 py-4 space-y-4">
        
        {{-- Search Within Sports --}}
        <div class="relative">
            <input 
                type="text" 
                placeholder="Search sports..." 
                x-model="searchQuery"
                class="w-full pl-8 pr-3 py-2 rounded-xl input-dark text-xs placeholder-text-secondary/50"
            >
            <i class="fas fa-search absolute left-2.5 top-2.5 text-[10px] text-text-secondary/60"></i>
        </div>

        {{-- AI Matches recommendation card --}}
        <div class="p-3 rounded-xl glass-subtle border-accent/15">
            <div class="flex items-center gap-1.5 text-[9px] uppercase font-bold text-accent tracking-wider mb-1">
                <i class="fas fa-brain text-xs animate-bounce-subtle"></i> <span>AI RECOMMENDATIONS</span>
            </div>
            <p class="text-[10px] text-white font-semibold">Arsenal Win vs Liverpool</p>
            <p class="text-[9px] text-text-secondary mt-0.5">Win probability: 88% | Odds: 1.75</p>
        </div>

        {{-- 1. Favorites List --}}
        <div x-show="favorites.length > 0 && searchQuery === ''" class="space-y-1">
            <span class="text-[9px] uppercase tracking-widest text-text-secondary font-black block mb-2 px-1">🌟 PERSONALIZED FAVORITES</span>
            <template x-for="sport in sports.filter(s => favorites.includes(s.name))" :key="sport.key">
                <div class="space-y-1">
                    <div class="flex items-center justify-between group">
                        <a 
                            href="#" 
                            @click.prevent="toggleDropdown(sport.key); $dispatch('change-sport-filter', { sport: sport.key, league: 'all' })"
                            class="flex-1 flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold text-white hover:bg-white/5 transition-colors"
                        >
                            <span x-text="sport.emoji"></span>
                            <span x-text="sport.name"></span>
                            <i x-show="sport.leagues && sport.leagues.length > 0" class="fas fa-chevron-down text-[8px] opacity-50 transition-transform duration-200" :class="{'rotate-180': openDropdown === sport.key}"></i>
                            <span class="ml-auto text-[9px] text-accent font-bold" x-text="sport.count"></span>
                        </a>
                        <button @click="toggleFavorite(sport.name)" class="px-2 text-text-secondary hover:text-accent opacity-50 group-hover:opacity-100 transition-all">
                            <i class="fas fa-star text-[10px] text-accent"></i>
                        </button>
                    </div>
                    
                    {{-- Dropdown Container --}}
                    <div x-show="openDropdown === sport.key" x-transition class="pl-8 pr-2 py-1 space-y-1 bg-secondary/15 rounded-lg border border-white/5">
                        <template x-for="league in sport.leagues" :key="league">
                            <a 
                                href="#" 
                                @click.prevent.stop="$dispatch('change-sport-filter', { sport: sport.key, league: league })"
                                class="block py-1.5 text-[10px] text-text-secondary hover:text-accent border-b border-white/[0.02] last:border-0 transition-colors font-medium"
                                x-text="league"
                            ></a>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        {{-- 2. General Sports List --}}
        <div class="space-y-1">
            <span class="text-[9px] uppercase tracking-widest text-text-secondary font-black block mb-2 px-1">🏆 SPORTS LEAGUES</span>
            
            <template x-for="sport in filteredSports()" :key="sport.key">
                <div class="space-y-1">
                    <div class="flex items-center justify-between group">
                        <a 
                            href="#" 
                            @click.prevent="toggleDropdown(sport.key); $dispatch('change-sport-filter', { sport: sport.key, league: 'all' })"
                            class="flex-1 flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold text-text-secondary hover:text-white hover:bg-white/5 transition-colors"
                        >
                            <span x-text="sport.emoji"></span>
                            <span x-text="sport.name"></span>
                            <i x-show="sport.leagues && sport.leagues.length > 0" class="fas fa-chevron-down text-[8px] opacity-50 transition-transform duration-200" :class="{'rotate-180': openDropdown === sport.key}"></i>
                            <span class="ml-auto text-[9px] text-text-secondary/60 group-hover:text-accent font-semibold" x-text="sport.count"></span>
                        </a>
                        <button @click="toggleFavorite(sport.name)" class="px-2 text-text-secondary hover:text-accent opacity-30 group-hover:opacity-100 transition-all">
                            <i class="fas fa-star text-[10px]" :class="favorites.includes(sport.name) ? 'text-accent' : 'text-text-secondary'"></i>
                        </button>
                    </div>
                    
                    {{-- Dropdown Container --}}
                    <div x-show="openDropdown === sport.key" x-transition class="pl-8 pr-2 py-1 space-y-1 bg-secondary/15 rounded-lg border border-white/5">
                        <template x-for="league in sport.leagues" :key="league">
                            <a 
                                href="#" 
                                @click.prevent.stop="$dispatch('change-sport-filter', { sport: sport.key, league: league })"
                                class="block py-1.5 text-[10px] text-text-secondary hover:text-accent border-b border-white/[0.02] last:border-0 transition-colors font-medium"
                                x-text="league"
                            ></a>
                        </template>
                    </div>
                </div>
            </template>

            <div x-show="filteredSports().length === 0" class="text-center py-4 text-xs text-text-secondary">
                No sports matches found
            </div>
        </div>

    </div>

    {{-- Bottom Section: System info --}}
    <div class="p-4 border-t border-white/[0.06] text-center text-[9px] text-text-secondary/40 font-mono">
        SEGYRICBET v3.0 // SECURE
    </div>

</aside>
