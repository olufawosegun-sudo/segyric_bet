{{-- ============================================================ --}}
{{-- SEGYRICBET — Live Betting Command Center                     --}}
{{-- ============================================================ --}}

@extends('layouts.app')

@section('title', 'Live Command Center — SEGYRICBET')
@section('meta_description', 'The world\'s most advanced live betting terminal. Real-time AI predictions, statistical streams, and instant market access.')

@section('content')

<script>
    window.dashboardLiveMatches = @json($liveMatches);
    document.addEventListener('alpine:init', () => {
        Alpine.data('dashboardComponent', () => ({
            currency: '{{ $currencySymbol }}',
            balance: {{ $totalBalance }},
            activeTab: new URLSearchParams(window.location.search).get('sport') || 'all',
            activeLeague: 'all',
            matchStatusFilter: 'all',
            simulatedOdds: window.dashboardLiveMatches,
            betBuilderActive: false,
            betBuilderSelections: [],
            
            // Advanced Betslip States
            autoCashoutActive: false,
            autoCashoutThreshold: 2.5,
            betInsuranceActive: false,
            smartBoostActive: true,
            bookingCode: null,
            qrModalOpen: false,
            retrieveInput: '',
            
            // Advanced Markets Tab
            activeMarketTab: 'popular',
            
            // Stats Hub Tab
            activeStatsTab: 'h2h',
            
            // Social Chat States
            chatInput: '',
            chatMessages: [
                { user: 'cryptobet_pro', text: 'Staking big on Manchester City under 3.5!', time: '16:02', vip: 'ELITE' },
                { user: 'segyric_whale', text: 'Just copied your slip, let\'s ride! SGY-X7K9P2 🚀', time: '16:03', vip: 'PLATINUM' },
                { user: 'lasgidi_boss', text: 'Are we locking in the Arsenal corners combo?', time: '16:04', vip: 'GOLD' },
            ],
            
            sendChatMessage() {
                if (this.chatInput.trim() !== '') {
                    this.chatMessages.push({
                        user: '{{ $user->username }}',
                        text: this.chatInput,
                        time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
                        vip: 'GOLD'
                    });
                    this.chatInput = '';
                }
            },
            
            // Booking code actions
            generateBookingCode() {
                const codes = ['SGY-X7K9P2', 'SGY-M8T4QB', 'SGY-Z5R1NP', 'SGY-A4K8W1', 'SGY-P2Q9T6'];
                this.bookingCode = codes[Math.floor(Math.random() * codes.length)];
                this.qrModalOpen = true;
            },
            
            retrieveBookingCode() {
                const code = this.retrieveInput.trim().toUpperCase();
                if (code !== '') {
                    // Simulate loading selection
                    this.$store.betslip.clear();
                    this.$store.betslip.add('Manchester City vs Real Madrid', 'Home win', '2.10');
                    this.$store.betslip.add('Lakers vs Celtics', 'Over 218.5 Points', '1.85');
                    alert('Booking code ' + code + ' loaded successfully!');
                    this.retrieveInput = '';
                }
            },

            filteredMatches() {
                var currentTab = this.activeTab;
                var currentLeague = this.activeLeague;
                var currentStatus = this.matchStatusFilter;
                var matches = this.simulatedOdds;
                
                if (currentTab !== 'all') {
                    matches = matches.filter(function(m) {
                        return m.sport === currentTab;
                    });
                }
                if (currentLeague !== 'all') {
                    matches = matches.filter(function(m) {
                        return m.league === currentLeague;
                    });
                }
                if (currentStatus !== 'all') {
                    matches = matches.filter(function(m) {
                        return m.status === currentStatus;
                    });
                }
                return matches;
            },
            trackerMatch() {
                var matches = this.filteredMatches();
                return matches.length > 0 ? matches[0] : null;
            },
            randScore(matchId, type) {
                var seed = (matchId * (type === 'home' ? 7 : 13)) % 5;
                return seed > 3 ? 1 : seed;
            },
            simulateOddsUpdate() {
                this.simulatedOdds.forEach(function(match) {
                    let changeProbability = Math.random();
                    if (changeProbability > 0.6) {
                        let oddChange = (Math.random() * 0.15 - 0.07);
                        let option = Math.floor(Math.random() * 3);
                        
                        if (option === 0) {
                            let cur = parseFloat(match.oddA);
                            match.oddA = (cur + oddChange).toFixed(2);
                            match.state = oddChange > 0 ? 'up' : 'down';
                        } else if (option === 1) {
                            if (match.oddX !== '-') {
                                let cur = parseFloat(match.oddX);
                                match.oddX = (cur + oddChange).toFixed(2);
                                match.state = oddChange > 0 ? 'up' : 'down';
                            }
                        } else {
                            let cur = parseFloat(match.oddB);
                            match.oddB = (cur + oddChange).toFixed(2);
                            match.state = oddChange > 0 ? 'up' : 'down';
                        }
                        // clear state after 2 seconds
                        setTimeout(function() { match.state = ''; }, 2000);
                    }
                });
            },
            initSim() {
                var self = this;
                setInterval(function() { self.simulateOddsUpdate(); }, 4000);
            },
            initChart() {
                const ctx = document.getElementById('aiChart')?.getContext('2d');
                if (ctx) {
                    var match = this.trackerMatch();
                    new Chart(ctx, {
                        type: 'doughnut',
                        data: {
                            labels: [match ? match.teamA : 'Home', 'Draw', match ? match.teamB : 'Away'],
                            datasets: [{
                                data: [58, 22, 20],
                                backgroundColor: ['#00FF88', '#FFD700', '#FF4D67'],
                                borderWidth: 0
                            }]
                        },
                        options: {
                            responsive: true,
                            cutout: '75%',
                            plugins: {
                                legend: { display: false }
                            }
                        }
                    });
                }
            }
        }));

        // Listen for retrieve-booking-code from parent
        window.addEventListener('retrieve-booking-code', (e) => {
            const component = document.getElementById('dashboardRoot')?.__x?.$data;
            if (component) {
                component.retrieveInput = e.detail;
                component.retrieveBookingCode();
            }
        });
    });
</script>

<div 
    id="dashboardRoot"
    x-data="dashboardComponent"
    @change-sport-filter.window="
        activeTab = ($event.detail && typeof $event.detail === 'object' && $event.detail.sport) ? $event.detail.sport : $event.detail;
        activeLeague = ($event.detail && typeof $event.detail === 'object' && $event.detail.league) ? $event.detail.league : 'all';
        matchStatusFilter = ($event.detail && typeof $event.detail === 'object' && $event.detail.status) ? $event.detail.status : 'all';
    "
    x-init="initSim()"
    class="flex flex-col lg:flex-row min-h-[calc(100vh-5rem)] lg:h-[calc(100vh-5rem)] bg-deep-space lg:overflow-hidden"
>

    {{-- COLUMN 1: INTEGRATED SPORTS NAVIGATION SIDEBAR --}}
    @include('layouts.sidebar')

    {{-- COLUMN 2: CENTER ARENA (LIVE BETTING COMMAND CENTER) --}}
    <div class="flex-1 lg:overflow-y-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
        
        {{-- Header bar --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-white/[0.06] pb-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-display font-black text-white uppercase tracking-tight flex items-center gap-3">
                    <span>Live Command Center</span>
                    <span class="badge-accent px-2.5 py-1 rounded-lg text-[9px] font-mono tracking-widest uppercase">ONLINE</span>
                </h1>
                <p class="text-xs text-text-secondary mt-1">Welcome, <span class="text-accent font-semibold">{{ $user->username }}</span>. All systems operational.</p>
            </div>
            <div class="flex items-center gap-3">
                {{-- Retrieve Booking Code Input --}}
                <div class="relative flex items-center">
                    <input 
                        type="text" 
                        placeholder="Enter Booking Code..." 
                        x-model="retrieveInput"
                        @keyup.enter="retrieveBookingCode()"
                        class="pl-3 pr-8 py-1.5 rounded-lg bg-secondary/50 border border-white/5 text-[10px] text-white placeholder-text-secondary/50 focus:outline-none focus:border-accent w-36 transition-all"
                    >
                    <button @click="retrieveBookingCode()" class="absolute right-2 text-accent hover:text-white text-[10px]">
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
                <div class="text-xs text-text-secondary">
                    REFRESH: <span class="px-2 py-1 rounded bg-secondary text-white font-mono font-bold">4.0s</span>
                </div>
            </div>
        </div>

        {{-- SECTION 4: Live Matches Center (Interactive F1 Momentum & Stats Radar) --}}
        <div x-show="trackerMatch()" x-transition class="glass-ultra rounded-2xl p-5 space-y-4">
            <div class="flex justify-between items-center text-[10px] text-text-secondary font-mono tracking-widest">
                <div class="flex items-center gap-2">
                    <span class="relative flex h-2 w-2"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-premium-red opacity-75"></span><span class="relative inline-flex rounded-full h-2 w-2 bg-premium-red"></span></span>
                    <span class="text-premium-red font-bold">MATCH TRACKER // <span x-text="trackerMatch() ? trackerMatch().teamA.toUpperCase() + ' vs ' + trackerMatch().teamB.toUpperCase() : ''"></span></span>
                </div>
                <span class="badge-accent px-2 py-0.5 rounded-lg text-[8px]">LIVE</span>
            </div>

            <div class="grid md:grid-cols-12 gap-6 items-center">
                <div class="md:col-span-8 space-y-4">
                    <span class="text-[9px] uppercase tracking-wider text-text-secondary block font-bold">ATTACK MOMENTUM METRIC</span>
                    <div class="relative h-16 rounded-lg bg-secondary/80 border border-white/5 flex items-center justify-between px-4 overflow-hidden">
                        {{-- Home Momentum --}}
                        <div class="flex items-end gap-1 h-12 w-[45%] justify-end">
                            <div class="w-1.5 h-[30%] bg-accent rounded-t"></div>
                            <div class="w-1.5 h-[50%] bg-accent rounded-t"></div>
                            <div class="w-1.5 h-[70%] bg-accent rounded-t"></div>
                            <div class="w-1.5 h-[90%] bg-accent rounded-t"></div>
                        </div>
                        
                        {{-- Center Divider --}}
                        <div class="w-[1px] h-full bg-white/10 flex items-center justify-center">
                            <div class="w-2 h-2 rounded-full bg-white border border-accent"></div>
                        </div>

                        {{-- Away Momentum --}}
                        <div class="flex items-end gap-1 h-12 w-[45%] justify-start">
                            <div class="w-1.5 h-[40%] bg-neon-blue rounded-t"></div>
                            <div class="w-1.5 h-[20%] bg-neon-blue rounded-t"></div>
                            <div class="w-1.5 h-[10%] bg-neon-blue rounded-t"></div>
                        </div>
                    </div>
                    
                    {{-- Telemetry indicators --}}
                    <div class="grid grid-cols-4 gap-2 text-center text-[10px]">
                        <div class="p-2 rounded-lg bg-secondary/40 border border-white/5">
                            <p class="text-text-secondary text-[8px] uppercase">Shots On Target</p>
                            <p class="text-sm font-bold text-white mt-0.5" x-text="trackerMatch() ? (randScore(trackerMatch().id, 'home') * 2 + 1) + ' - ' + (randScore(trackerMatch().id, 'away') * 2) : '0 - 0'"></p>
                        </div>
                        <div class="p-2 rounded-lg bg-secondary/40 border border-white/5">
                            <p class="text-text-secondary text-[8px] uppercase">Possession</p>
                            <p class="text-sm font-bold text-white mt-0.5" x-text="trackerMatch() ? (52 + randScore(trackerMatch().id, 'home') * 4) + '% - ' + (48 - randScore(trackerMatch().id, 'home') * 4) + '%' : '50% - 50%'"></p>
                        </div>
                        <div class="p-2 rounded-lg bg-secondary/40 border border-white/5">
                            <p class="text-text-secondary text-[8px] uppercase">Corners</p>
                            <p class="text-sm font-bold text-white mt-0.5" x-text="trackerMatch() ? (randScore(trackerMatch().id, 'home') + 3) + ' - ' + (randScore(trackerMatch().id, 'away') + 1) : '0 - 0'"></p>
                        </div>
                        <div class="p-2 rounded-lg bg-secondary/40 border border-white/5">
                            <p class="text-text-secondary text-[8px] uppercase">Yellow Cards</p>
                            <p class="text-sm font-bold text-white mt-0.5" x-text="trackerMatch() ? randScore(trackerMatch().id, 'home') + ' - ' + randScore(trackerMatch().id, 'away') : '0 - 0'"></p>
                        </div>
                    </div>
                </div>

                {{-- Goal probability gauge --}}
                <div class="md:col-span-4 flex flex-col items-center">
                    <span class="text-[9px] uppercase tracking-wider text-text-secondary block font-bold mb-2">GOAL PROBABILITY</span>
                    <div class="relative w-28 h-28 flex items-center justify-center">
                        <div class="absolute inset-0 rounded-full border-[8px] border-white/5"></div>
                        <div class="absolute inset-0 rounded-full border-[8px] border-t-accent border-r-accent border-b-transparent border-l-transparent animate-spin" style="animation-duration: 3.5s;"></div>
                        <div class="text-center z-10">
                            <p class="text-xl font-display font-black text-white" x-text="trackerMatch() ? (64 + randScore(trackerMatch().id, 'home') * 4.5).toFixed(1) + '%' : '0%'"></p>
                            <p class="text-[8px] text-accent uppercase font-bold tracking-wider"><span x-text="trackerMatch() ? trackerMatch().teamA : ''"></span> next</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Match list with tabs --}}
        <div class="glass-ultra rounded-2xl p-5 space-y-4">
            <div class="flex justify-between items-center pb-2 border-b border-white/5">
                <div>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider">MARKET ODDS OVERVIEW</h3>
                    <p class="text-[10px] text-text-secondary mt-0.5">Electric Emerald indicates value shifts.</p>
                </div>
                <div class="flex gap-1.5 bg-secondary/80 p-1 rounded-lg border border-white/5">
                    <button 
                        @click="matchStatusFilter = 'live'" 
                        :class="matchStatusFilter === 'live' ? 'bg-accent/15 text-accent border border-accent/10 shadow-sm' : 'text-text-secondary hover:text-white'" 
                        class="px-3.5 py-1.5 rounded-md text-[10px] font-black uppercase transition-all tracking-wider flex items-center gap-1.5"
                    >
                        <span class="w-1.5 h-1.5 rounded-full bg-live-indicator live-pulse-dot"></span>
                        <span>LIVE NOW</span>
                    </button>
                    <button 
                        @click="matchStatusFilter = 'upcoming'" 
                        :class="matchStatusFilter === 'upcoming' ? 'bg-premium-surface/60 text-white border border-white/10' : 'text-text-secondary hover:text-white'" 
                        class="px-3.5 py-1.5 rounded-md text-[10px] font-black uppercase transition-all tracking-wider flex items-center gap-1.5"
                    >
                        <i class="far fa-clock text-[10px] text-neon-blue"></i>
                        <span>UPCOMING</span>
                    </button>
                    <button 
                        @click="matchStatusFilter = 'all'" 
                        :class="matchStatusFilter === 'all' ? 'bg-premium-surface/60 text-white border border-white/10' : 'text-text-secondary hover:text-white'" 
                        class="px-3.5 py-1.5 rounded-md text-[10px] font-black uppercase transition-all tracking-wider"
                    >
                        <span>ALL</span>
                    </button>
                </div>
            </div>

            <div class="space-y-3">
                <template x-for="match in filteredMatches()" :key="match.id">
                    <div class="p-4 rounded-xl bg-secondary/30 border border-white/5 hover:border-accent/10 transition-colors flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <span :class="match.status === 'live' ? 'live-dot' : 'bg-text-secondary/40'" class="rounded-full" style="width:6px;height:6px;"></span>
                                <span :class="match.status === 'live' ? 'text-live-indicator' : 'text-text-secondary'" class="text-[9px] font-mono tracking-widest uppercase" x-text="match.status === 'live' ? 'LIVE NOW // IN-PLAY' : 'UPCOMING // ' + match.date + ' ' + match.time"></span>
                            </div>
                            <h4 class="text-xs font-bold text-white mt-1" x-text="match.teamA + ' vs ' + match.teamB"></h4>
                            <div class="flex items-center gap-4 mt-2 text-[10px] text-text-secondary">
                                <span><i class="fas fa-chart-bar mr-1 text-accent"></i> Volume: <span x-text="match.volume" class="text-white"></span></span>
                                <span><i class="fas fa-robot mr-1 text-[#00D9FF]"></i> AI Suggests: <span x-text="match.prediction" class="text-accent font-bold"></span></span>
                            </div>
                        </div>

                        {{-- Odds buttons --}}
                        <div class="flex items-center gap-2">
                            <button 
                                @click="$store.betslip.add(match.teamA + ' vs ' + match.teamB, 'Home win', match.oddA)"
                                :class="{'active': $store.betslip.selections.some(x => x.match === (match.teamA + ' vs ' + match.teamB) && x.selection === 'Home win'), 'animate-odds-up': match.state === 'up', 'animate-odds-down': match.state === 'down'}"
                                class="odds-btn px-4 py-2.5 rounded-lg flex flex-col items-center justify-center w-20 min-h-12"
                            >
                                <span class="text-[8px] text-text-secondary uppercase">1</span>
                                <span class="text-xs font-mono font-bold mt-0.5" x-text="match.oddA"></span>
                            </button>
                            <button 
                                @click="$store.betslip.add(match.teamA + ' vs ' + match.teamB, 'Draw', match.oddX)"
                                :class="{'active': $store.betslip.selections.some(x => x.match === (match.teamA + ' vs ' + match.teamB) && x.selection === 'Draw'), 'animate-odds-up': match.state === 'up', 'animate-odds-down': match.state === 'down'}"
                                :disabled="match.oddX === '-'"
                                class="odds-btn px-4 py-2.5 rounded-lg flex flex-col items-center justify-center w-20 min-h-12"
                            >
                                <span class="text-[8px] text-text-secondary uppercase">X</span>
                                <span class="text-xs font-mono font-bold mt-0.5" x-text="match.oddX"></span>
                            </button>
                            <button 
                                @click="$store.betslip.add(match.teamA + ' vs ' + match.teamB, 'Away win', match.oddB)"
                                :class="{'active': $store.betslip.selections.some(x => x.match === (match.teamA + ' vs ' + match.teamB) && x.selection === 'Away win'), 'animate-odds-up': match.state === 'up', 'animate-odds-down': match.state === 'down'}"
                                class="odds-btn px-4 py-2.5 rounded-lg flex flex-col items-center justify-center w-20 min-h-12"
                            >
                                <span class="text-[8px] text-text-secondary uppercase">2</span>
                                <span class="text-xs font-mono font-bold mt-0.5" x-text="match.oddB"></span>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- SECTION 9: ADVANCED BETTING MARKETS (1,000+ Markets layout) --}}
        <div x-show="trackerMatch()" x-transition class="glass-ultra rounded-2xl p-5 space-y-4">
            <div class="flex justify-between items-center pb-2 border-b border-white/5">
                <div>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider">ADVANCED WAGERING TERMINAL</h3>
                    <p class="text-[10px] text-text-secondary mt-0.5">Over 1,000 sports derivatives available for <span class="text-accent font-bold" x-text="trackerMatch() ? trackerMatch().teamA + ' vs ' + trackerMatch().teamB : ''"></span>.</p>
                </div>
                <div class="flex gap-1.5 text-[9px] font-bold">
                    <button @click="activeMarketTab = 'popular'" :class="activeMarketTab === 'popular' ? 'text-accent border-b border-accent' : 'text-text-secondary'" class="pb-1">POPULAR</button>
                    <button @click="activeMarketTab = 'goals'" :class="activeMarketTab === 'goals' ? 'text-accent border-b border-accent' : 'text-text-secondary'" class="pb-1">GOALS O/U</button>
                    <button @click="activeMarketTab = 'props'" :class="activeMarketTab === 'props' ? 'text-accent border-b border-accent' : 'text-text-secondary'" class="pb-1">PLAYER PROPS</button>
                </div>
            </div>

            {{-- Tab Contents --}}
            <div x-show="activeMarketTab === 'popular'" class="grid grid-cols-2 gap-4 pt-2">
                <div class="p-3 rounded-lg bg-secondary/30 border border-white/5 space-y-2">
                    <p class="text-[10px] text-text-secondary uppercase font-bold">Double Chance</p>
                    <div class="grid grid-cols-3 gap-2">
                        <button @click="$store.betslip.add(trackerMatch().teamA + ' vs ' + trackerMatch().teamB, 'DC 1X', '1.25')" class="odds-btn py-2 rounded text-xs">1X: 1.25</button>
                        <button @click="$store.betslip.add(trackerMatch().teamA + ' vs ' + trackerMatch().teamB, 'DC 12', '1.30')" class="odds-btn py-2 rounded text-xs">12: 1.30</button>
                        <button @click="$store.betslip.add(trackerMatch().teamA + ' vs ' + trackerMatch().teamB, 'DC X2', '1.45')" class="odds-btn py-2 rounded text-xs">X2: 1.45</button>
                    </div>
                </div>
                <div class="p-3 rounded-lg bg-secondary/30 border border-white/5 space-y-2">
                    <p class="text-[10px] text-text-secondary uppercase font-bold">Both Teams to Score (BTTS)</p>
                    <div class="grid grid-cols-2 gap-2">
                        <button @click="$store.betslip.add(trackerMatch().teamA + ' vs ' + trackerMatch().teamB, 'BTTS Yes', '1.75')" class="odds-btn py-2 rounded text-xs">Yes: 1.75</button>
                        <button @click="$store.betslip.add(trackerMatch().teamA + ' vs ' + trackerMatch().teamB, 'BTTS No', '1.95')" class="odds-btn py-2 rounded text-xs">No: 1.95</button>
                    </div>
                </div>
            </div>

            <div x-show="activeMarketTab === 'goals'" class="grid grid-cols-2 gap-4 pt-2">
                <div class="p-3 rounded-lg bg-secondary/30 border border-white/5 space-y-2">
                    <p class="text-[10px] text-text-secondary uppercase font-bold">Over/Under 2.5 Goals</p>
                    <div class="grid grid-cols-2 gap-2">
                        <button @click="$store.betslip.add(trackerMatch().teamA + ' vs ' + trackerMatch().teamB, 'Over 2.5 Goals', '1.80')" class="odds-btn py-2 rounded text-xs">Over 2.5: 1.80</button>
                        <button @click="$store.betslip.add(trackerMatch().teamA + ' vs ' + trackerMatch().teamB, 'Under 2.5 Goals', '1.90')" class="odds-btn py-2 rounded text-xs">Under 2.5: 1.90</button>
                    </div>
                </div>
                <div class="p-3 rounded-lg bg-secondary/30 border border-white/5 space-y-2">
                    <p class="text-[10px] text-text-secondary uppercase font-bold">Over/Under 3.5 Goals</p>
                    <div class="grid grid-cols-2 gap-2">
                        <button @click="$store.betslip.add(trackerMatch().teamA + ' vs ' + trackerMatch().teamB, 'Over 3.5 Goals', '2.60')" class="odds-btn py-2 rounded text-xs">Over 3.5: 2.60</button>
                        <button @click="$store.betslip.add(trackerMatch().teamA + ' vs ' + trackerMatch().teamB, 'Under 3.5 Goals', '1.45')" class="odds-btn py-2 rounded text-xs">Under 3.5: 1.45</button>
                    </div>
                </div>
            </div>

            <div x-show="activeMarketTab === 'props'" class="grid grid-cols-2 gap-4 pt-2">
                <div class="p-3 rounded-lg bg-secondary/30 border border-white/5 space-y-2">
                    <p class="text-[10px] text-text-secondary uppercase font-bold">Anytime Goalscorer</p>
                    <div class="grid grid-cols-2 gap-2">
                        <button @click="$store.betslip.add(trackerMatch().teamA + ' vs ' + trackerMatch().teamB, 'Haaland Anytime', '1.65')" class="odds-btn py-2 rounded text-xs">E. Haaland: 1.65</button>
                        <button @click="$store.betslip.add(trackerMatch().teamA + ' vs ' + trackerMatch().teamB, 'Vinicius Anytime', '2.10')" class="odds-btn py-2 rounded text-xs">V. Junior: 2.10</button>
                    </div>
                </div>
                <div class="p-3 rounded-lg bg-secondary/30 border border-white/5 space-y-2">
                    <p class="text-[10px] text-text-secondary uppercase font-bold">First Goalscorer</p>
                    <div class="grid grid-cols-2 gap-2">
                        <button @click="$store.betslip.add(trackerMatch().teamA + ' vs ' + trackerMatch().teamB, 'Haaland First', '3.40')" class="odds-btn py-2 rounded text-xs">E. Haaland: 3.40</button>
                        <button @click="$store.betslip.add(trackerMatch().teamA + ' vs ' + trackerMatch().teamB, 'Vinicius First', '4.50')" class="odds-btn py-2 rounded text-xs">V. Junior: 4.50</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION 14: STATISTICS HUB (Injuries, Head to Head, expected goals) --}}
        <div x-show="trackerMatch()" x-transition class="glass-ultra rounded-2xl p-5 space-y-4">
            <div class="flex justify-between items-center pb-2 border-b border-white/5">
                <div>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider"><i class="fas fa-chart-line mr-1 text-[#00D9FF]"></i> STATISTICS ANALYTICS HUB</h3>
                    <p class="text-[10px] text-text-secondary mt-0.5">Real-time team form, injuries list, and head-to-head records.</p>
                </div>
                <div class="flex gap-1.5 text-[9px] font-bold">
                    <button @click="activeStatsTab = 'h2h'" :class="activeStatsTab === 'h2h' ? 'text-accent border-b border-accent' : 'text-text-secondary'" class="pb-1">HEAD TO HEAD</button>
                    <button @click="activeStatsTab = 'form'" :class="activeStatsTab === 'form' ? 'text-accent border-b border-accent' : 'text-text-secondary'" class="pb-1">FORM MATRIX</button>
                    <button @click="activeStatsTab = 'injuries'" :class="activeStatsTab === 'injuries' ? 'text-accent border-b border-accent' : 'text-text-secondary'" class="pb-1">INJURIES</button>
                </div>
            </div>

            {{-- H2H Tab --}}
            <div x-show="activeStatsTab === 'h2h'" class="space-y-2.5 text-xs">
                <div class="flex justify-between text-text-secondary">
                    <span>Recent Encounters:</span>
                    <span class="text-white font-bold">5 Matches (3 Home Wins, 1 Draw, 1 Away Win)</span>
                </div>
                <div class="w-full h-2.5 rounded-full bg-secondary overflow-hidden flex">
                    <div class="bg-accent h-full w-[60%]"></div>
                    <div class="bg-gold-highlight h-full w-[20%]"></div>
                    <div class="bg-danger h-full w-[20%]"></div>
                </div>
                <div class="flex justify-between text-[9px] text-text-secondary">
                    <span>Man City Wins (60%)</span>
                    <span>Draw (20%)</span>
                    <span>Real Madrid Wins (20%)</span>
                </div>
            </div>

            {{-- Form Tab --}}
            <div x-show="activeStatsTab === 'form'" class="grid grid-cols-2 gap-4 text-xs pt-1">
                <div>
                    <span class="text-text-secondary uppercase text-[8px] block font-bold mb-1" x-text="trackerMatch().teamA + ' FORM'"></span>
                    <div class="flex gap-1.5">
                        <span class="w-5 h-5 rounded bg-accent text-[#0B0F1A] font-black flex items-center justify-center text-[9px]">W</span>
                        <span class="w-5 h-5 rounded bg-accent text-[#0B0F1A] font-black flex items-center justify-center text-[9px]">W</span>
                        <span class="w-5 h-5 rounded bg-gold-highlight text-[#0B0F1A] font-black flex items-center justify-center text-[9px]">D</span>
                        <span class="w-5 h-5 rounded bg-accent text-[#0B0F1A] font-black flex items-center justify-center text-[9px]">W</span>
                        <span class="w-5 h-5 rounded bg-danger text-white font-black flex items-center justify-center text-[9px]">L</span>
                    </div>
                </div>
                <div>
                    <span class="text-text-secondary uppercase text-[8px] block font-bold mb-1" x-text="trackerMatch().teamB + ' FORM'"></span>
                    <div class="flex gap-1.5">
                        <span class="w-5 h-5 rounded bg-accent text-[#0B0F1A] font-black flex items-center justify-center text-[9px]">W</span>
                        <span class="w-5 h-5 rounded bg-gold-highlight text-[#0B0F1A] font-black flex items-center justify-center text-[9px]">D</span>
                        <span class="w-5 h-5 rounded bg-gold-highlight text-[#0B0F1A] font-black flex items-center justify-center text-[9px]">D</span>
                        <span class="w-5 h-5 rounded bg-accent text-[#0B0F1A] font-black flex items-center justify-center text-[9px]">W</span>
                        <span class="w-5 h-5 rounded bg-accent text-[#0B0F1A] font-black flex items-center justify-center text-[9px]">W</span>
                    </div>
                </div>
            </div>

            {{-- Injuries Tab --}}
            <div x-show="activeStatsTab === 'injuries'" class="grid grid-cols-2 gap-4 text-[10px] pt-1">
                <div class="space-y-1">
                    <span class="text-text-secondary uppercase text-[8px] font-bold block" x-text="trackerMatch().teamA + ' MISSING'"></span>
                    <p class="text-white font-semibold">Kevin De Bruyne <span class="text-danger font-bold">(Hamstring)</span></p>
                    <p class="text-white font-semibold">John Stones <span class="text-gold-highlight font-bold">(Fitness Check)</span></p>
                </div>
                <div class="space-y-1">
                    <span class="text-text-secondary uppercase text-[8px] font-bold block" x-text="trackerMatch().teamB + ' MISSING'"></span>
                    <p class="text-white font-semibold">Jude Bellingham <span class="text-danger font-bold">(Suspended)</span></p>
                    <p class="text-white font-semibold">Eder Militao <span class="text-danger font-bold">(Knee Injury)</span></p>
                </div>
            </div>
        </div>

    </div>

    {{-- COLUMN 3: RIGHT PANEL (ADVANCED BETSLIP, AI PREDICTIONS & SOCIAL WAGERS CHAT) --}}
    <div class="hidden xl:flex flex-col w-[360px] bg-cosmic-navy/40 border-l border-white/[0.06] p-5 space-y-6 overflow-y-auto">
        
        {{-- Section 1: AI Prediction Radar widget --}}
        <div x-show="trackerMatch()" x-transition class="glass-ultra rounded-2xl p-4 space-y-4">
            <div class="flex items-center gap-1.5 text-[10px] font-bold uppercase text-accent tracking-wider border-b border-white/[0.06] pb-2">
                <i class="fas fa-brain text-xs"></i> <span>AI PREDICTION CENTER</span>
            </div>

            <div class="flex justify-center py-2" x-init="setTimeout(function() { initChart(); }, 500)">
                <div class="relative w-36 h-36">
                    <canvas id="aiChart"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                        <span class="text-2xl font-display font-black text-white" x-text="trackerMatch() ? (52 + randScore(trackerMatch().id, 'home') * 4) + '%' : '50%'"></span>
                        <span class="text-[8px] text-text-secondary uppercase" x-text="trackerMatch() ? trackerMatch().teamA.toUpperCase() + ' PROBABILITY' : 'WIN PROBABILITY'"></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION 10: ADVANCED BETSLIP PANEL (Supports Single, Acca up to 50, Cashout, QR & booking codes) --}}
        <div class="glass-ultra rounded-2xl p-4 flex flex-col justify-between min-h-[420px]">
            <div>
                <div class="flex justify-between items-center border-b border-white/5 pb-2.5 mb-4">
                    <span class="text-xs font-bold text-white uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fas fa-ticket-alt text-accent text-xs"></i> <span>Betslip Terminal</span>
                    </span>
                    <span class="px-2 py-0.5 rounded-full bg-accent/15 text-accent text-[9px] font-black" x-text="$store.betslip.selections.length + ' SELECTIONS'"></span>
                </div>

                {{-- Selections list --}}
                <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                    <template x-for="item in $store.betslip.selections" :key="item.match">
                        <div class="p-3 rounded-lg bg-secondary/50 border border-white/5 relative group">
                            <button @click="$store.betslip.remove(item.match)" class="absolute top-2 right-2 text-text-secondary hover:text-danger text-[10px]">
                                <i class="fas fa-times"></i>
                            </button>
                            <p class="text-[9px] text-text-secondary uppercase font-bold" x-text="item.match"></p>
                            <p class="text-xs font-bold text-white mt-0.5" x-text="item.selection"></p>
                            <div class="flex justify-between items-center mt-2">
                                <span class="text-[9px] text-[#00D9FF] font-mono">LIVE ODDS</span>
                                <span class="text-xs font-mono font-black text-accent" x-text="item.odd"></span>
                            </div>
                        </div>
                    </template>

                    <div x-show="$store.betslip.selections.length === 0" class="text-center py-10 text-xs text-text-secondary">
                        Select odds to compile your wager slip. Supports up to 50 legs.
                    </div>
                </div>
            </div>

            {{-- Calculations & config --}}
            <div x-show="$store.betslip.selections.length > 0" class="pt-4 border-t border-white/5 space-y-4">
                
                {{-- Smart Stake Recommendations --}}
                <div class="space-y-1.5">
                    <p class="text-[9px] text-text-secondary font-bold uppercase">Smart Stake recommendations:</p>
                    <div class="grid grid-cols-4 gap-1.5">
                        <button @click="$store.betslip.stake = 500" class="py-1 rounded bg-white/5 hover:bg-white/10 text-white font-mono text-[9px] font-bold">₦500</button>
                        <button @click="$store.betslip.stake = 1000" class="py-1 rounded bg-white/5 hover:bg-white/10 text-white font-mono text-[9px] font-bold">₦1,000</button>
                        <button @click="$store.betslip.stake = 5000" class="py-1 rounded bg-white/5 hover:bg-white/10 text-white font-mono text-[9px] font-bold">₦5,000</button>
                        <button @click="$store.betslip.stake = 10000" class="py-1 rounded bg-white/5 hover:bg-white/10 text-white font-mono text-[9px] font-bold">₦10,000</button>
                    </div>
                </div>

                {{-- Advanced Betslip Toggles (Sec 10) --}}
                <div class="space-y-2 p-3 rounded-lg bg-secondary/50 border border-white/5 text-[9px]">
                    <div class="flex items-center justify-between">
                        <span class="text-text-secondary uppercase font-bold"><i class="fas fa-shield-alt text-[#00FF88] mr-1"></i> Auto Cash Out</span>
                        <input type="checkbox" x-model="autoCashoutActive" class="rounded accent-accent">
                    </div>
                    <div x-show="autoCashoutActive" class="flex items-center justify-between pt-1" x-transition>
                        <span class="text-text-secondary">Cash Out Odds Threshold:</span>
                        <input type="number" step="0.1" x-model="autoCashoutThreshold" class="w-12 bg-[#0B0F1A] border border-white/10 rounded px-1.5 text-center text-white">
                    </div>

                    <div class="flex items-center justify-between border-t border-white/5 pt-2">
                        <span class="text-text-secondary uppercase font-bold"><i class="fas fa-check-double text-gold-highlight mr-1"></i> Bet Insurance</span>
                        <input type="checkbox" x-model="betInsuranceActive" class="rounded accent-accent">
                    </div>
                </div>

                {{-- Totals --}}
                <div class="space-y-1.5 text-xs">
                    <div class="flex justify-between">
                        <span class="text-text-secondary">Combined Odds:</span>
                        <span class="text-white font-mono font-bold" x-text="$store.betslip.totalOdds()"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-text-secondary">Est. Returns:</span>
                        <span class="text-accent font-mono font-black" x-text="currency + $store.betslip.returns()"></span>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="grid grid-cols-2 gap-2">
                    <button 
                        @click="generateBookingCode()"
                        class="py-3 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-bold text-white uppercase text-center active:scale-95 transition-all"
                    >
                        Save Booking Code
                    </button>
                    <button 
                        @click="alert('Bet wagers submitted successfully!'); $store.betslip.clear()"
                        class="py-3 rounded-xl bg-gradient-to-r from-accent to-[#00d9a6] hover:shadow-lg hover:shadow-accent/25 text-xs font-black uppercase text-[#060A12] active:scale-95 transition-all"
                    >
                        Place Live Slip
                    </button>
                </div>
            </div>
        </div>

        {{-- SECTION 11: SOCIAL BETTING (Live Group Chat Panel) --}}
        <div class="glass-ultra rounded-2xl p-4 space-y-4">
            <div class="flex items-center justify-between border-b border-white/5 pb-2">
                <span class="text-xs font-bold text-white uppercase tracking-wider flex items-center gap-1.5">
                    <i class="fas fa-comments text-accent text-xs"></i> <span>COMMUNITY BET CHAT</span>
                </span>
                <span class="w-2 h-2 rounded-full bg-[#00FF88] animate-pulse"></span>
            </div>

            {{-- Messages Area --}}
            <div class="space-y-3 h-48 overflow-y-auto pr-1 text-[10px]">
                <template x-for="msg in chatMessages">
                    <div class="p-2 rounded bg-secondary/40 border border-white/5 space-y-0.5">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-white" x-text="msg.user"></span>
                            <span class="px-1 py-0.2 rounded bg-accent/10 text-accent font-black text-[7px]" x-text="msg.vip"></span>
                        </div>
                        <p class="text-text-secondary" x-text="msg.text"></p>
                    </div>
                </template>
            </div>

            {{-- Message Input --}}
            <div class="relative flex items-center">
                <input 
                    type="text" 
                    placeholder="Type bet memo..." 
                    x-model="chatInput"
                    @keyup.enter="sendChatMessage()"
                    class="w-full pl-3 pr-8 py-2 rounded-lg bg-secondary/50 border border-white/5 text-[10px] text-white placeholder-text-secondary/50 focus:outline-none focus:border-accent"
                >
                <button @click="sendChatMessage()" class="absolute right-2.5 text-accent hover:text-white">
                    <i class="fas fa-paper-plane text-[10px]"></i>
                </button>
            </div>
        </div>

    </div>

    {{-- Booking Code QR Modal popup --}}
    <div 
        x-show="qrModalOpen" 
        class="fixed inset-0 z-50 bg-black/80 backdrop-blur-md flex items-center justify-center p-4"
        x-transition
        x-cloak
    >
        <div 
            @click.away="qrModalOpen = false"
            class="w-full max-w-xs p-6 rounded-3xl glass-ultra text-center space-y-5"
        >
            <div class="flex justify-between items-center border-b border-white/5 pb-2">
                <span class="text-xs font-bold text-white uppercase">Wager Booking Ticket</span>
                <button @click="qrModalOpen = false" class="text-text-secondary hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div>
                <p class="text-[9px] text-text-secondary uppercase">BOOKING CODE</p>
                <p class="text-2xl font-display font-black text-accent mt-1 tracking-wider" x-text="bookingCode"></p>
            </div>

            {{-- Fake QR Code --}}
            <div class="w-36 h-36 bg-white p-2 rounded-2xl mx-auto flex items-center justify-center">
                <svg class="w-full h-full text-black" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 5 H40 V40 H5 Z M10 10 V35 H35 V10 Z" fill="black"/>
                    <path d="M60 5 H95 V40 H60 Z M65 10 V35 H90 V10 Z" fill="black"/>
                    <path d="M5 60 H40 V95 H5 Z M10 65 V90 H35 V65 Z" fill="black"/>
                    <path d="M50 50 H55 V55 H50 Z M55 55 H60 V60 H55 Z M60 60 H65 V65 H60 Z M50 60 H55 V65 H50 Z" fill="black"/>
                    <path d="M70 70 H90 V90 H70 Z" fill="black"/>
                </svg>
            </div>

            <div class="flex gap-2">
                <button @click="alert('Booking ticket printed successfully!'); qrModalOpen = false" class="flex-1 py-2 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 text-[10px] text-white font-bold uppercase">
                    Print Slip
                </button>
                <button @click="navigator.clipboard.writeText(bookingCode); alert('Booking code copied to clipboard!'); qrModalOpen = false" class="flex-1 py-2 rounded-xl bg-accent text-[#0B0F1A] hover:shadow-lg text-[10px] text-[#060A12] font-black uppercase">
                    Copy Code
                </button>
            </div>
        </div>
    </div>

</div>

@endsection
