{{-- ============================================================ --}}
{{-- SEGYRICBET — Award-Winning Homepage                          --}}
{{-- 11 Premium Sections | Luxury Futurism | AI-Powered           --}}
{{-- ============================================================ --}}

@extends('layouts.app')

@section('title', 'SEGYRICBET — The Future of Sports Betting')
@section('meta_description', 'Experience the world\'s most advanced AI-powered sportsbook. Premium design, intelligent predictions, real-time analytics, and instant payouts.')

@section('content')

{{-- ================================================================
     SECTION 1: INTELLIGENT HERO — AI Betting Command Center
     ================================================================ --}}
<section class="relative min-h-[90vh] flex items-center overflow-hidden pt-8 pb-20">
    {{-- Ambient mesh gradient --}}
    <div class="absolute inset-0 mesh-gradient z-0"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-deep-space via-transparent to-deep-space z-0"></div>
    
    {{-- Floating orbs --}}
    <div class="absolute top-1/4 left-[15%] w-[400px] h-[400px] bg-accent/[0.04] rounded-full blur-[120px] animate-float z-0"></div>
    <div class="absolute bottom-1/4 right-[15%] w-[350px] h-[350px] bg-electric-purple/[0.04] rounded-full blur-[100px] animate-float-slow z-0"></div>
    <div class="absolute top-1/2 left-1/2 w-[300px] h-[300px] bg-cyber-blue/[0.03] rounded-full blur-[110px] animate-float z-0" style="animation-delay:2s"></div>

    <div class="relative w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 z-10">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-16 items-center">

            {{-- Left: Personalized Command Center --}}
            <div class="lg:col-span-7 space-y-8">
                {{-- Greeting Badge --}}
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-subtle text-xs font-semibold">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-accent opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-accent"></span>
                    </span>
                    <span class="text-accent">AI ENGINE ACTIVE</span>
                    <span class="text-text-secondary">•</span>
                    <span class="text-text-secondary">{{ now()->format('l, M d') }}</span>
                </div>

                {{-- Hero Headline --}}
                <div class="space-y-4">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-display font-black leading-[1.05] tracking-tight">
                        <span class="text-white">The Future of</span><br>
                        <span class="gradient-text">Sports Betting</span>
                    </h1>
                    <p class="text-base sm:text-lg text-text-secondary max-w-xl leading-relaxed">
                        AI-powered predictions, real-time analytics, and the most premium betting experience ever created. Welcome to <span class="text-white font-semibold">SEGYRICBET</span>.
                    </p>
                </div>

                {{-- CTA Buttons --}}
                <div class="flex flex-col sm:flex-row items-start gap-4">
                    <a href="{{ url('/signup') }}" class="btn-primary px-8 py-4 rounded-2xl text-sm font-black uppercase tracking-wider flex items-center gap-2">
                        Start Betting <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                    <a href="{{ url('/dashboard') }}" class="btn-ghost px-8 py-4 rounded-2xl text-sm font-semibold flex items-center gap-2">
                        <i class="fas fa-play text-accent text-xs"></i> Explore Platform
                    </a>
                </div>

                {{-- Live Stats Counters --}}
                <div class="flex flex-wrap items-center gap-6 pt-4">
                    @php
                        $heroStats = [
                            ['value' => '48,290+', 'label' => 'Active Bettors', 'color' => 'text-accent'],
                            ['value' => '1,250+', 'label' => 'Live Matches', 'color' => 'text-cyber-blue'],
                            ['value' => '₦8.4B', 'label' => 'Staked Today', 'color' => 'text-gold'],
                        ];
                    @endphp
                    @foreach($heroStats as $stat)
                        <div class="flex flex-col">
                            <span class="text-2xl font-display font-black {{ $stat['color'] }}">{{ $stat['value'] }}</span>
                            <span class="text-[10px] text-text-secondary uppercase tracking-wider font-semibold mt-0.5">{{ $stat['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Right: Live Intelligence Cards --}}
            <div class="lg:col-span-5 space-y-4">
                {{-- AI Prediction Card --}}
                <div class="glass-ultra rounded-3xl p-6 space-y-5 hover:scale-[1.01] transition-transform duration-500">
                    <div class="flex justify-between items-center text-[10px] font-mono tracking-widest border-b border-white/[0.06] pb-3">
                        <span class="text-accent flex items-center gap-1.5">
                            <i class="fas fa-brain"></i> AI PREDICTION ENGINE
                        </span>
                        <span class="badge-accent px-2 py-0.5 rounded-lg text-[8px] font-bold">LIVE</span>
                    </div>

                    @php
                        $heroMatch = \Illuminate\Support\Facades\DB::table('live_matches')
                            ->orderByRaw("status = 'live' DESC")
                            ->orderBy('commence_time', 'asc')
                            ->first();
                    @endphp

                    @if($heroMatch)
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-xs font-bold text-white">{{ $heroMatch->home_team }} vs {{ $heroMatch->away_team }}</span>
                                @if($heroMatch->status === 'live')
                                    <span class="badge-red px-2 py-0.5 rounded-lg text-[8px] font-bold uppercase">LIVE</span>
                                @else
                                    <span class="text-[9px] text-text-secondary font-mono">{{ date('d M H:i', strtotime($heroMatch->commence_time)) }}</span>
                                @endif
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <button @click="$store.betslip.add('{{ $heroMatch->home_team }} vs {{ $heroMatch->away_team }}', 'Home win', '{{ number_format($heroMatch->odds_home ?: 1.85, 2) }}')" class="odds-btn py-3 rounded-xl text-center">
                                    <p class="text-[8px] text-text-secondary uppercase">1</p>
                                    <p class="text-sm font-bold text-accent mt-0.5">{{ number_format($heroMatch->odds_home ?: 1.85, 2) }}</p>
                                </button>
                                <button @click="$store.betslip.add('{{ $heroMatch->home_team }} vs {{ $heroMatch->away_team }}', 'Draw', '{{ number_format($heroMatch->odds_draw ?: 3.10, 2) }}')" class="odds-btn py-3 rounded-xl text-center">
                                    <p class="text-[8px] text-text-secondary uppercase">X</p>
                                    <p class="text-sm font-bold text-accent mt-0.5">{{ number_format($heroMatch->odds_draw ?: 3.10, 2) }}</p>
                                </button>
                                <button @click="$store.betslip.add('{{ $heroMatch->home_team }} vs {{ $heroMatch->away_team }}', 'Away win', '{{ number_format($heroMatch->odds_away ?: 2.20, 2) }}')" class="odds-btn py-3 rounded-xl text-center">
                                    <p class="text-[8px] text-text-secondary uppercase">2</p>
                                    <p class="text-sm font-bold text-accent mt-0.5">{{ number_format($heroMatch->odds_away ?: 2.20, 2) }}</p>
                                </button>
                            </div>
                        </div>
                        {{-- AI Confidence Bar --}}
                        <div class="space-y-2">
                            <div class="flex justify-between text-[10px]">
                                <span class="text-text-secondary">AI Confidence</span>
                                <span class="text-accent font-bold">87.4%</span>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-white/[0.06] overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-accent to-cyber-blue rounded-full" style="width: 87.4%"></div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-sm text-text-secondary">AI Engine analyzing upcoming matches...</p>
                        </div>
                    @endif
                </div>

                {{-- Quick Stats Mini Cards --}}
                <div class="grid grid-cols-2 gap-4">
                    <div class="glass-subtle rounded-2xl p-4 text-center">
                        <p class="text-2xl font-display font-black text-gold">94.2%</p>
                        <p class="text-[9px] text-text-secondary uppercase tracking-wider mt-1">AI Accuracy Rate</p>
                    </div>
                    <div class="glass-subtle rounded-2xl p-4 text-center">
                        <p class="text-2xl font-display font-black text-electric-purple">50+</p>
                        <p class="text-[9px] text-text-secondary uppercase tracking-wider mt-1">Sports Covered</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ================================================================
     SECTION 5: LIVE WINNER WALL — Premium Animated Marquee
     ================================================================ --}}
<div class="relative bg-cosmic-navy/50 py-4 border-y border-white/[0.04] overflow-hidden z-10">
    <div class="absolute left-0 top-0 bottom-0 w-32 bg-gradient-to-r from-deep-space to-transparent z-20 pointer-events-none"></div>
    <div class="absolute right-0 top-0 bottom-0 w-32 bg-gradient-to-l from-deep-space to-transparent z-20 pointer-events-none"></div>
    <div class="flex items-center whitespace-nowrap animate-marquee">
        @php
            $marqueeWinners = [
                ['name' => 'cryptobet_pro', 'won' => '₦480,000', 'game' => 'Aviator', 'emoji' => '✈️', 'tier' => 'ELITE'],
                ['name' => 'segyric_whale', 'won' => '₦1,850,000', 'game' => 'UCL Combo', 'emoji' => '⚽', 'tier' => 'DIAMOND'],
                ['name' => 'kofi_stakes', 'won' => '₦320,000', 'game' => 'Crash Game', 'emoji' => '📈', 'tier' => 'GOLD'],
                ['name' => 'vip_operator3', 'won' => '₦7,450,000', 'game' => 'Premier League', 'emoji' => '⚽', 'tier' => 'BLACK DIAMOND'],
                ['name' => 'lasgidi_boss', 'won' => '₦650,000', 'game' => 'Lucky Numbers', 'emoji' => '🎰', 'tier' => 'PLATINUM'],
                ['name' => 'f1_analyst', 'won' => '₦1,120,000', 'game' => 'Monaco GP', 'emoji' => '🏎', 'tier' => 'GOLD'],
                ['name' => 'esport_fanatic', 'won' => '₦950,000', 'game' => 'PGL Major', 'emoji' => '🎮', 'tier' => 'ELITE'],
            ];
        @endphp
        @for($i = 0; $i < 2; $i++)
            @foreach($marqueeWinners as $winner)
                <div class="inline-flex items-center gap-2.5 mx-8 text-xs font-medium text-white">
                    <span class="w-2 h-2 rounded-full bg-accent animate-pulse"></span>
                    <span class="font-bold">{{ $winner['name'] }}</span>
                    <span class="text-text-secondary">won</span>
                    <span class="text-accent font-black">{{ $winner['won'] }}</span>
                    <span class="text-text-secondary">on</span>
                    <span class="px-2 py-0.5 rounded-lg bg-white/[0.04] border border-white/[0.08] text-[10px] text-white flex items-center gap-1">
                        <span>{{ $winner['emoji'] }}</span> <span>{{ $winner['game'] }}</span>
                    </span>
                </div>
            @endforeach
        @endfor
    </div>
</div>


{{-- ================================================================
     SECTION 3: AI HOT PICKS — Intelligent Betting Center
     ================================================================ --}}
<section class="py-20 relative z-10 reveal-section" id="ai-hot-picks">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-12">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full glass-subtle text-[10px] font-bold mb-4">
                    <i class="fas fa-brain text-accent"></i>
                    <span class="text-accent uppercase tracking-wider">AI PREDICTION ENGINE</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-display font-black text-white">AI Hot Picks</h2>
                <p class="text-sm text-text-secondary mt-2 max-w-lg">High-probability selections curated by our neural prediction engine, updated in real-time.</p>
            </div>
            <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-accent hover:text-white transition-colors flex items-center gap-2">
                View All Predictions <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
                if (!function_exists('resolveSportMeta')) {
                    function resolveSportMeta($sportKeyRaw) {
                        $sportKeyRaw = strtolower($sportKeyRaw);
                        $parts = explode('_', $sportKeyRaw);
                        $base = $parts[0];
                        $mapping = [
                            'soccer' => ['name' => 'Football', 'key' => 'football', 'emoji' => '⚽', 'icon' => 'fa-futbol'],
                            'football' => ['name' => 'Football', 'key' => 'football', 'emoji' => '⚽', 'icon' => 'fa-futbol'],
                            'basketball' => ['name' => 'Basketball', 'key' => 'basketball', 'emoji' => '🏀', 'icon' => 'fa-basketball-ball'],
                            'tennis' => ['name' => 'Tennis', 'key' => 'tennis', 'emoji' => '🎾', 'icon' => 'fa-table-tennis'],
                            'cricket' => ['name' => 'Cricket', 'key' => 'cricket', 'emoji' => '🏏', 'icon' => 'fa-baseball-ball'],
                            'rugby' => ['name' => 'Rugby', 'key' => 'rugby', 'emoji' => '🏉', 'icon' => 'fa-football-ball'],
                            'baseball' => ['name' => 'Baseball', 'key' => 'baseball', 'emoji' => '⚾', 'icon' => 'fa-baseball-ball'],
                            'icehockey' => ['name' => 'Ice Hockey', 'key' => 'hockey', 'emoji' => '🏒', 'icon' => 'fa-hockey-puck'],
                            'hockey' => ['name' => 'Hockey', 'key' => 'hockey', 'emoji' => '🏒', 'icon' => 'fa-hockey-puck'],
                            'americanfootball' => ['name' => 'American Football', 'key' => 'american-football', 'emoji' => '🏈', 'icon' => 'fa-football-ball'],
                            'golf' => ['name' => 'Golf', 'key' => 'golf', 'emoji' => '⛳', 'icon' => 'fa-golf-ball'],
                            'mma' => ['name' => 'MMA', 'key' => 'mma', 'emoji' => '🥊', 'icon' => 'fa-fist-raised'],
                            'boxing' => ['name' => 'Boxing', 'key' => 'boxing', 'emoji' => '🥊', 'icon' => 'fa-fist-raised'],
                            'esports' => ['name' => 'Esports', 'key' => 'esports', 'emoji' => '🎮', 'icon' => 'fa-gamepad'],
                            'aussierules' => ['name' => 'Aussie Rules', 'key' => 'aussie-rules', 'emoji' => '🏉', 'icon' => 'fa-football-ball'],
                            'rugbyleague' => ['name' => 'Rugby League', 'key' => 'rugby-league', 'emoji' => '🏉', 'icon' => 'fa-football-ball'],
                            'politics' => ['name' => 'Politics', 'key' => 'politics', 'emoji' => '🏛️', 'icon' => 'fa-landmark'],
                            'tabletennis' => ['name' => 'Table Tennis', 'key' => 'table-tennis', 'emoji' => '🏓', 'icon' => 'fa-table-tennis']
                        ];
                        if (isset($mapping[$base])) return $mapping[$base];
                        $prettyName = ucfirst($base);
                        return ['name' => $prettyName, 'key' => strtolower($prettyName), 'emoji' => '🏆', 'icon' => 'fa-trophy'];
                    }
                }

                $dbMatches = \Illuminate\Support\Facades\DB::table('live_matches')
                    ->orderByRaw("status = 'live' DESC")
                    ->orderBy('commence_time', 'asc')
                    ->limit(3)
                    ->get();
                
                $hotPicks = [];
                foreach ($dbMatches as $match) {
                    $confidenceNum = rand(85, 96);
                    $oddsVal = $match->odds_home ?: 1.85;
                    $stakeNum = rand(5, 15) * 1000;
                    $hotPicks[] = [
                        'match' => $match->home_team . ' vs ' . $match->away_team,
                        'league' => $match->sport_title,
                        'market' => $match->home_team . ' Win',
                        'odds' => number_format($oddsVal, 2),
                        'confidence' => $confidenceNum . '%',
                        'risk' => $confidenceNum >= 90 ? 'Low' : 'Moderate',
                        'risk_color' => $confidenceNum >= 90 ? 'badge-accent' : 'badge-gold',
                        'stake' => '₦' . number_format($stakeNum),
                        'return' => '₦' . number_format($stakeNum * $oddsVal),
                    ];
                }

                if (empty($hotPicks)) {
                    $hotPicks = [
                        ['match' => 'Manchester City vs Real Madrid', 'league' => 'Champions League', 'market' => 'Man City Win', 'odds' => '2.10', 'confidence' => '92%', 'risk' => 'Low', 'risk_color' => 'badge-accent', 'stake' => '₦15,000', 'return' => '₦31,500'],
                        ['match' => 'Lakers vs Celtics', 'league' => 'NBA', 'market' => 'Over 218.5', 'odds' => '1.85', 'confidence' => '88%', 'risk' => 'Moderate', 'risk_color' => 'badge-gold', 'stake' => '₦10,000', 'return' => '₦18,500'],
                        ['match' => 'NAVI vs FaZe Clan', 'league' => 'CS2 Major', 'market' => 'NAVI Win Map 1', 'odds' => '1.75', 'confidence' => '91%', 'risk' => 'Low', 'risk_color' => 'badge-accent', 'stake' => '₦20,000', 'return' => '₦35,000'],
                    ];
                }
            @endphp

            @foreach($hotPicks as $index => $pick)
                <div class="glass-ultra rounded-3xl p-6 space-y-5 relative overflow-hidden group hover:-translate-y-1 transition-all duration-500" style="animation-delay: {{ $index * 100 }}ms">
                    {{-- Glow on hover --}}
                    <div class="absolute -top-20 -right-20 w-40 h-40 bg-accent/[0.06] rounded-full blur-[60px] opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>

                    <div class="flex justify-between items-center border-b border-white/[0.06] pb-3 relative z-10">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-brain text-cyber-blue text-xs"></i>
                            <span class="text-[9px] font-mono text-cyber-blue tracking-wider uppercase">{{ $pick['league'] }}</span>
                        </div>
                        <span class="{{ $pick['risk_color'] }} px-2.5 py-1 rounded-lg text-[8px] font-bold uppercase tracking-wider">
                            {{ $pick['risk'] }} Risk
                        </span>
                    </div>

                    <div class="relative z-10">
                        <h4 class="text-sm font-bold text-white">{{ $pick['match'] }}</h4>
                        <p class="text-xs text-text-secondary mt-1">AI Suggests: <span class="text-white font-semibold">{{ $pick['market'] }}</span></p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 text-xs relative z-10">
                        <div>
                            <span class="text-text-secondary text-[10px]">Confidence</span>
                            <p class="text-white font-display font-black text-lg mt-0.5">{{ $pick['confidence'] }}</p>
                        </div>
                        <div>
                            <span class="text-text-secondary text-[10px]">Expected Return</span>
                            <p class="text-gold font-display font-black text-lg mt-0.5">{{ $pick['return'] }}</p>
                        </div>
                    </div>

                    <button 
                        @click="$store.betslip.add('{{ $pick['match'] }}', '{{ $pick['market'] }}', '{{ $pick['odds'] }}')"
                        class="w-full py-3.5 rounded-xl btn-primary text-xs font-black uppercase tracking-wider flex items-center justify-center gap-2 relative z-10"
                    >
                        Add to Slip · Odds {{ $pick['odds'] }}
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ================================================================
     SECTION 4: LIVE EVENTS TERMINAL
     ================================================================ --}}
<section class="py-20 bg-cosmic-navy/30 border-y border-white/[0.04] relative z-10 reveal-section" id="live-arena">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-10">
            <div>
                <h2 class="text-3xl sm:text-4xl font-display font-black text-white flex items-center gap-3">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-premium-red opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-premium-red"></span>
                    </span>
                    Live Events
                </h2>
                <p class="text-sm text-text-secondary mt-2">Real-time odds and 1,000+ markets per event.</p>
            </div>
            <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-accent hover:text-white transition-colors flex items-center gap-2">
                Open Command Center <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @php
                $dbLiveMatches = \Illuminate\Support\Facades\DB::table('live_matches')
                    ->orderByRaw("status = 'live' DESC")
                    ->orderBy('commence_time', 'asc')
                    ->limit(6)
                    ->get();
                
                $liveMatches = [];
                foreach ($dbLiveMatches as $match) {
                    $meta = resolveSportMeta($match->sport_key);
                    $timeLabel = $match->status === 'live' ? 'LIVE ' . rand(15, 88) . '\'' : date('d M H:i', strtotime($match->commence_time));
                    $liveMatches[] = [
                        'league' => $match->sport_title,
                        'home' => $match->home_team,
                        'away' => $match->away_team,
                        'time' => $timeLabel,
                        'score' => $match->status === 'live' ? ($match->home_score . ' - ' . $match->away_score) : 'vs',
                        'odds' => [
                            number_format($match->odds_home ?: 1.85, 2),
                            number_format($match->odds_draw ?: 3.10, 2),
                            number_format($match->odds_away ?: 2.20, 2),
                        ],
                        'emoji' => $meta['emoji'],
                        'status' => $match->status
                    ];
                }

                if (empty($liveMatches)) {
                    $liveMatches = [
                        ['league' => 'Champions League', 'home' => 'Arsenal', 'away' => 'Liverpool', 'time' => 'LIVE 72\'', 'score' => '2 - 2', 'odds' => ['2.20', '3.10', '3.50'], 'emoji' => '⚽', 'status' => 'live'],
                        ['league' => 'La Liga', 'home' => 'Real Madrid', 'away' => 'Barcelona', 'time' => 'LIVE 45\'', 'score' => '1 - 0', 'odds' => ['1.55', '4.20', '6.00'], 'emoji' => '⚽', 'status' => 'live'],
                        ['league' => 'Serie A', 'home' => 'Juventus', 'away' => 'Inter Milan', 'time' => 'LIVE 12\'', 'score' => '0 - 0', 'odds' => ['2.90', '3.00', '2.60'], 'emoji' => '⚽', 'status' => 'live'],
                    ];
                }
            @endphp

            @foreach($liveMatches as $match)
                <div class="glass-ultra rounded-2xl p-5 space-y-4 hover:border-accent/20 transition-all duration-400 group">
                    <div class="flex items-center justify-between text-[10px]">
                        <span class="flex items-center gap-1.5 text-text-secondary">
                            <span>{{ $match['emoji'] }}</span>
                            <span class="font-semibold">{{ $match['league'] }}</span>
                        </span>
                        @if($match['status'] === 'live')
                            <span class="badge-red px-2.5 py-1 rounded-lg text-[8px] font-bold uppercase tracking-wider">{{ $match['time'] }}</span>
                        @else
                            <span class="text-[9px] text-text-secondary font-mono">{{ $match['time'] }}</span>
                        @endif
                    </div>

                    <div class="flex items-center justify-between py-1">
                        <div class="space-y-2 flex-1">
                            <p class="text-sm font-semibold text-white truncate">{{ $match['home'] }}</p>
                            <p class="text-sm font-semibold text-white truncate">{{ $match['away'] }}</p>
                        </div>
                        <div class="text-right font-display font-black text-white text-xl">
                            {{ $match['score'] }}
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-2 border-t border-white/[0.06] pt-3">
                        @foreach(['1' => 0, 'X' => 1, '2' => 2] as $label => $idx)
                            <button 
                                @click="$store.betslip.add('{{ $match['home'] }} vs {{ $match['away'] }}', '{{ $label === '1' ? 'Home win' : ($label === 'X' ? 'Draw' : 'Away win') }}', '{{ $match['odds'][$idx] }}')"
                                class="odds-btn py-3 rounded-xl text-center flex flex-col justify-center"
                            >
                                <span class="text-[8px] text-text-secondary font-mono">{{ $label }}</span>
                                <span class="text-xs font-bold text-accent mt-0.5">{{ $match['odds'][$idx] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ================================================================
     SECTION 7: IMMERSIVE SPORTS HUB — 3D Perspective Cards
     ================================================================ --}}
<section class="py-20 relative z-10 reveal-section" id="sports-categories">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full glass-subtle text-[10px] font-bold mb-4">
                <i class="fas fa-globe text-electric-purple"></i>
                <span class="text-electric-purple uppercase tracking-wider">GLOBAL SPORTS HUB</span>
            </div>
            <h2 class="text-3xl sm:text-4xl font-display font-black text-white">Every Sport. Every Market.</h2>
            <p class="text-sm text-text-secondary mt-2 max-w-lg mx-auto">Premium 3D cards for the world's biggest sports. Tap to explore.</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
            @php
                $sportsHub = [
                    ['emoji' => '⚽', 'name' => 'Football', 'key' => 'football', 'count' => 142, 'gradient' => 'from-emerald-500/10 to-emerald-900/20', 'glow' => 'group-hover:shadow-emerald-500/20'],
                    ['emoji' => '🏀', 'name' => 'Basketball', 'key' => 'basketball', 'count' => 68, 'gradient' => 'from-orange-500/10 to-orange-900/20', 'glow' => 'group-hover:shadow-orange-500/20'],
                    ['emoji' => '🎾', 'name' => 'Tennis', 'key' => 'tennis', 'count' => 45, 'gradient' => 'from-lime-500/10 to-lime-900/20', 'glow' => 'group-hover:shadow-lime-500/20'],
                    ['emoji' => '🎮', 'name' => 'eSports', 'key' => 'esports', 'count' => 89, 'gradient' => 'from-purple-500/10 to-purple-900/20', 'glow' => 'group-hover:shadow-purple-500/20'],
                    ['emoji' => '🥊', 'name' => 'MMA/Boxing', 'key' => 'boxing', 'count' => 16, 'gradient' => 'from-red-500/10 to-red-900/20', 'glow' => 'group-hover:shadow-red-500/20'],
                    ['emoji' => '🏏', 'name' => 'Cricket', 'key' => 'cricket', 'count' => 19, 'gradient' => 'from-sky-500/10 to-sky-900/20', 'glow' => 'group-hover:shadow-sky-500/20'],
                    ['emoji' => '🏐', 'name' => 'Volleyball', 'key' => 'volleyball', 'count' => 8, 'gradient' => 'from-yellow-500/10 to-yellow-900/20', 'glow' => 'group-hover:shadow-yellow-500/20'],
                    ['emoji' => '🏓', 'name' => 'Table Tennis', 'key' => 'table-tennis', 'count' => 26, 'gradient' => 'from-cyan-500/10 to-cyan-900/20', 'glow' => 'group-hover:shadow-cyan-500/20'],
                    ['emoji' => '✈️', 'name' => 'Aviator', 'key' => 'aviator', 'count' => null, 'gradient' => 'from-rose-500/10 to-rose-900/20', 'glow' => 'group-hover:shadow-rose-500/20'],
                    ['emoji' => '🎰', 'name' => 'Casino', 'key' => 'casino', 'count' => null, 'gradient' => 'from-amber-500/10 to-amber-900/20', 'glow' => 'group-hover:shadow-amber-500/20'],
                    ['emoji' => '🏒', 'name' => 'Hockey', 'key' => 'hockey', 'count' => 22, 'gradient' => 'from-blue-500/10 to-blue-900/20', 'glow' => 'group-hover:shadow-blue-500/20'],
                    ['emoji' => '🏈', 'name' => 'American FB', 'key' => 'american-football', 'count' => 15, 'gradient' => 'from-teal-500/10 to-teal-900/20', 'glow' => 'group-hover:shadow-teal-500/20'],
                ];
            @endphp

            @foreach($sportsHub as $sport)
                <a 
                    href="{{ url('/dashboard') }}?sport={{ $sport['key'] }}" 
                    class="group relative rounded-2xl overflow-hidden bg-gradient-to-br {{ $sport['gradient'] }} border border-white/[0.06] hover:border-accent/30 transition-all duration-500 p-5 flex flex-col items-center justify-center text-center aspect-square {{ $sport['glow'] }} hover:shadow-lg active:scale-95 sport-card-3d"
                >
                    <span class="text-4xl mb-3 filter drop-shadow-lg group-hover:scale-110 transition-transform duration-500">{{ $sport['emoji'] }}</span>
                    <span class="text-xs font-bold text-white tracking-wide uppercase leading-tight">{{ $sport['name'] }}</span>
                    @if($sport['count'])
                        <span class="badge-accent px-2 py-0.5 rounded-lg text-[8px] font-bold mt-2">{{ $sport['count'] }} live</span>
                    @else
                        <span class="badge-gold px-2 py-0.5 rounded-lg text-[8px] font-bold mt-2">PLAY NOW</span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</section>


{{-- ================================================================
     SECTION 6: VIRTUAL GAMES HUB
     ================================================================ --}}
<section class="py-20 bg-cosmic-navy/30 border-y border-white/[0.04] relative z-10 reveal-section" id="casino">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-12">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full glass-subtle text-[10px] font-bold mb-4">
                    <i class="fas fa-dice text-gold"></i>
                    <span class="text-gold uppercase tracking-wider">FAST GAMES & VIRTUALS</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-display font-black text-white">Virtual Games Hub</h2>
                <p class="text-sm text-text-secondary mt-2">Crash, spin, and win with certified instant-payout games.</p>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @php
                $casinoGames = [
                    ['name' => 'Aviator', 'gradient' => 'from-rose-500/15 to-rose-900/30', 'img' => '✈️', 'rtp' => '97.4%', 'players' => '14,820'],
                    ['name' => 'Crash Game', 'gradient' => 'from-emerald-500/15 to-teal-900/30', 'img' => '📈', 'rtp' => '98.5%', 'players' => '8,450'],
                    ['name' => 'Mines', 'gradient' => 'from-purple-500/15 to-indigo-900/30', 'img' => '💣', 'rtp' => '99.0%', 'players' => '6,210'],
                    ['name' => 'Lucky Wheel', 'gradient' => 'from-amber-500/15 to-orange-900/30', 'img' => '🎡', 'rtp' => '96.8%', 'players' => '3,110'],
                    ['name' => 'Lucky Numbers', 'gradient' => 'from-pink-500/15 to-fuchsia-900/30', 'img' => '🎰', 'rtp' => '97.5%', 'players' => '12,400'],
                    ['name' => 'Plinko', 'gradient' => 'from-blue-500/15 to-blue-900/30', 'img' => '🔵', 'rtp' => '99.2%', 'players' => '5,800'],
                ];
            @endphp
            @foreach($casinoGames as $cg)
                <div class="relative group rounded-2xl overflow-hidden bg-gradient-to-br {{ $cg['gradient'] }} border border-white/[0.06] hover:border-accent/30 transition-all duration-500 cursor-pointer flex flex-col justify-between p-5 aspect-[4/5]">
                    <div class="flex justify-between items-start">
                        <span class="px-2 py-1 rounded-lg bg-white/10 text-[8px] font-bold text-white tracking-widest uppercase">RTP {{ $cg['rtp'] }}</span>
                        <span class="text-[8px] text-text-secondary flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-accent animate-pulse"></span>
                            <span>{{ $cg['players'] }}</span>
                        </span>
                    </div>
                    <div class="text-5xl text-center select-none transform group-hover:scale-110 transition-transform duration-500 py-4">
                        {{ $cg['img'] }}
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-white truncate">{{ $cg['name'] }}</h4>
                        <span class="text-[9px] text-text-secondary group-hover:text-accent transition-colors duration-300">Launch Game &rarr;</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ================================================================
     SECTION 4: SOCIAL BETTING NETWORK — Tipsters & Leaderboard
     ================================================================ --}}
<section class="py-20 relative z-10 reveal-section" id="prediction-market">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-12 items-center">
            
            {{-- Info Left --}}
            <div class="lg:col-span-5 space-y-8">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full glass-subtle text-[10px] font-bold mb-4">
                        <i class="fas fa-users text-electric-purple"></i>
                        <span class="text-electric-purple uppercase tracking-wider">SOCIAL BETTING</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-display font-black text-white">Follow Elite Bettors</h2>
                    <p class="text-sm text-text-secondary mt-3 leading-relaxed">
                        Copy winning strategies, track analyst performance, and compete on the global leaderboard.
                    </p>
                </div>

                <div class="space-y-3">
                    @php
                        $socialFeatures = [
                            ['icon' => 'fa-copy', 'title' => 'Copy Betting', 'desc' => 'Replicate top bettor selections instantly', 'color' => 'text-accent bg-accent/10'],
                            ['icon' => 'fa-trophy', 'title' => 'Leaderboards', 'desc' => 'Weekly rankings with prize pools', 'color' => 'text-gold bg-gold/10'],
                            ['icon' => 'fa-robot', 'title' => 'AI Predictions', 'desc' => 'Machine learning models updated live', 'color' => 'text-cyber-blue bg-cyber-blue/10'],
                        ];
                    @endphp
                    @foreach($socialFeatures as $feat)
                        <div class="flex items-center gap-4 p-4 rounded-2xl glass-subtle hover:border-white/10 transition-all duration-300">
                            <div class="w-10 h-10 rounded-xl {{ $feat['color'] }} flex items-center justify-center flex-shrink-0">
                                <i class="fas {{ $feat['icon'] }} text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-white">{{ $feat['title'] }}</p>
                                <p class="text-xs text-text-secondary mt-0.5">{{ $feat['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Leaderboard Right --}}
            <div class="lg:col-span-7">
                <div class="glass-ultra rounded-3xl p-6 space-y-4">
                    <div class="flex justify-between items-center pb-3 border-b border-white/[0.06]">
                        <span class="text-sm font-bold text-white uppercase tracking-wider">Top Weekly Analysts</span>
                        <span class="text-[10px] text-premium-red font-mono font-bold">RESETS IN 2D 14H</span>
                    </div>

                    <div class="space-y-2.5">
                        @php
                            $leaderboard = [
                                ['rank' => '1', 'name' => 'cryptobet_pro', 'winnings' => '₦48,290,000', 'rate' => '94%', 'avatar' => 'CB', 'code' => 'SGY-X7K9P2', 'gradient' => 'from-gold to-amber-600'],
                                ['rank' => '2', 'name' => 'segyric_whale', 'winnings' => '₦36,800,000', 'rate' => '89%', 'avatar' => 'SW', 'code' => 'SGY-M8T4QB', 'gradient' => 'from-slate-300 to-slate-500'],
                                ['rank' => '3', 'name' => 'f1_telemetry', 'winnings' => '₦29,450,000', 'rate' => '88%', 'avatar' => 'FT', 'code' => 'SGY-Z5R1NP', 'gradient' => 'from-amber-700 to-amber-900'],
                            ];
                        @endphp
                        @foreach($leaderboard as $entry)
                            <div class="flex items-center justify-between p-4 rounded-2xl glass-subtle hover:border-accent/15 transition-all duration-300">
                                <div class="flex items-center gap-4">
                                    <span class="font-display font-black text-lg text-gold w-6">#{{ $entry['rank'] }}</span>
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $entry['gradient'] }} flex items-center justify-center shadow-lg">
                                        <span class="text-xs font-black text-deep-space">{{ $entry['avatar'] }}</span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-white">{{ $entry['name'] }}</p>
                                        <p class="text-[9px] text-cyber-blue font-mono mt-0.5">{{ $entry['code'] }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4">
                                    <div class="text-right hidden sm:block">
                                        <p class="text-sm font-bold text-accent">{{ $entry['winnings'] }}</p>
                                        <p class="text-[9px] text-text-secondary">Win rate: {{ $entry['rate'] }}</p>
                                    </div>
                                    <button 
                                        @click="if (window.location.pathname.includes('/dashboard')) { window.dispatchEvent(new CustomEvent('retrieve-booking-code', { detail: '{{ $entry['code'] }}' })); } else { window.location.href = '{{ url('/dashboard') }}?code={{ $entry['code'] }}'; }"
                                        class="px-4 py-2 rounded-xl btn-primary text-[10px] font-black uppercase tracking-wider active:scale-95 transition-all"
                                    >
                                        Copy Bet
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ================================================================
     SECTION 9 & 10: VIP SYSTEM + GAMIFICATION
     ================================================================ --}}
<section class="py-20 bg-cosmic-navy/30 border-y border-white/[0.04] relative z-10 reveal-section" id="promos">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-8 items-stretch">
            
            {{-- VIP Tiers --}}
            <div class="lg:col-span-7 glass-ultra rounded-3xl p-8 flex flex-col justify-between space-y-8">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full glass-subtle text-[10px] font-bold mb-4">
                        <i class="fas fa-crown text-gold"></i>
                        <span class="text-gold uppercase tracking-wider">VIP EXPERIENCE</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-display font-black text-white">Elite VIP Club</h2>
                    <p class="text-sm text-text-secondary mt-2">Climb the ranks from Bronze to Black Diamond. Every level unlocks exclusive rewards.</p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @php
                        $vipTiers = [
                            ['name' => 'Bronze', 'perk' => '2% Cashback', 'color' => 'border-amber-600/25 text-amber-500', 'bg' => 'bg-amber-500/5'],
                            ['name' => 'Silver', 'perk' => '5% Cashback', 'color' => 'border-slate-400/25 text-slate-300', 'bg' => 'bg-slate-300/5'],
                            ['name' => 'Gold', 'perk' => '7% Cashback', 'color' => 'border-gold/25 text-gold', 'bg' => 'bg-gold/5'],
                            ['name' => 'Platinum', 'perk' => '10% Cashback', 'color' => 'border-cyber-blue/25 text-cyber-blue', 'bg' => 'bg-cyber-blue/5'],
                            ['name' => 'Diamond', 'perk' => '12% Cashback', 'color' => 'border-electric-purple/25 text-electric-purple', 'bg' => 'bg-electric-purple/5'],
                            ['name' => 'Black Diamond', 'perk' => '15% Cashback', 'color' => 'border-accent/25 text-accent', 'bg' => 'bg-accent/5'],
                        ];
                    @endphp
                    @foreach($vipTiers as $tier)
                        <div class="p-4 rounded-2xl border {{ $tier['color'] }} {{ $tier['bg'] }} flex flex-col justify-center text-center hover:scale-[1.02] transition-transform duration-300">
                            <p class="text-xs font-black uppercase tracking-wider">{{ $tier['name'] }}</p>
                            <p class="text-[10px] mt-1 opacity-80">{{ $tier['perk'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Gamification: Daily Missions --}}
            <div class="lg:col-span-5 glass-ultra rounded-3xl p-8 flex flex-col justify-between space-y-6">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full glass-subtle text-[10px] font-bold mb-4">
                        <i class="fas fa-crosshairs text-cyber-blue"></i>
                        <span class="text-cyber-blue uppercase tracking-wider">GAMIFICATION</span>
                    </div>
                    <h3 class="text-xl font-display font-black text-white">Daily Missions</h3>
                    <p class="text-xs text-text-secondary mt-1">Complete activities to earn loyalty points and unlock rewards.</p>
                </div>

                <div class="space-y-3">
                    @php
                        $missions = [
                            ['title' => 'Place 3 Live Bets', 'points' => '+150 Pts', 'done' => true, 'progress' => 100],
                            ['title' => 'Stake ₦5,000 on eSports', 'points' => '+300 Pts', 'done' => false, 'progress' => 40],
                            ['title' => 'Build 5+ Leg Accumulator', 'points' => '+500 Pts', 'done' => false, 'progress' => 0],
                        ];
                    @endphp
                    @foreach($missions as $m)
                        <div class="p-3.5 rounded-xl glass-subtle space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    @if($m['done'])
                                        <div class="w-6 h-6 rounded-lg bg-accent/15 border border-accent/30 flex items-center justify-center text-accent text-xs"><i class="fas fa-check"></i></div>
                                    @else
                                        <div class="w-6 h-6 rounded-lg bg-white/[0.04] border border-white/[0.08]"></div>
                                    @endif
                                    <span class="text-xs font-semibold text-white">{{ $m['title'] }}</span>
                                </div>
                                <span class="text-[10px] font-bold text-accent">{{ $m['points'] }}</span>
                            </div>
                            <div class="w-full h-1 rounded-full bg-white/[0.06] overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-accent to-cyber-blue rounded-full transition-all duration-500" style="width: {{ $m['progress'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-4 rounded-2xl bg-accent/[0.06] border border-accent/15 flex justify-between items-center">
                    <div>
                        <p class="text-[9px] text-text-secondary uppercase tracking-wider font-bold">TOTAL POINTS</p>
                        <p class="text-lg font-display font-black text-accent mt-0.5">2,450</p>
                    </div>
                    <button class="btn-primary px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-wider">
                        Redeem
                    </button>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ================================================================
     SECTION 11: SEGYRIC WORLD — Complete Betting Ecosystem
     ================================================================ --}}
<section class="py-20 relative z-10 reveal-section" id="segyric-world">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full glass-subtle text-[10px] font-bold mb-4">
                <i class="fas fa-globe text-accent"></i>
                <span class="text-accent uppercase tracking-wider">SEGYRIC WORLD</span>
            </div>
            <h2 class="text-3xl sm:text-4xl font-display font-black text-white">One Platform. Infinite Possibilities.</h2>
            <p class="text-sm text-text-secondary mt-2 max-w-lg mx-auto">A complete betting ecosystem designed for the next generation.</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            @php
                $ecosystem = [
                    ['icon' => 'fa-bolt', 'name' => 'Sportsbook', 'desc' => '50+ sports', 'color' => 'text-accent', 'glow' => 'group-hover:shadow-accent/15'],
                    ['icon' => 'fa-dice', 'name' => 'Casino', 'desc' => '500+ games', 'color' => 'text-gold', 'glow' => 'group-hover:shadow-gold/15'],
                    ['icon' => 'fa-plane-departure', 'name' => 'Aviator', 'desc' => 'Crash game', 'color' => 'text-premium-red', 'glow' => 'group-hover:shadow-premium-red/15'],
                    ['icon' => 'fa-gamepad', 'name' => 'Virtual Sports', 'desc' => '24/7 action', 'color' => 'text-electric-purple', 'glow' => 'group-hover:shadow-electric-purple/15'],
                    ['icon' => 'fa-video', 'name' => 'Live Casino', 'desc' => 'Real dealers', 'color' => 'text-cyber-blue', 'glow' => 'group-hover:shadow-cyber-blue/15'],
                    ['icon' => 'fa-chart-line', 'name' => 'Predictions', 'desc' => 'AI-powered', 'color' => 'text-accent', 'glow' => 'group-hover:shadow-accent/15'],
                    ['icon' => 'fa-futbol', 'name' => 'Fantasy', 'desc' => 'Build teams', 'color' => 'text-gold', 'glow' => 'group-hover:shadow-gold/15'],
                    ['icon' => 'fa-users', 'name' => 'Social Betting', 'desc' => 'Copy & share', 'color' => 'text-electric-purple', 'glow' => 'group-hover:shadow-electric-purple/15'],
                    ['icon' => 'fa-gift', 'name' => 'Rewards Hub', 'desc' => 'Daily prizes', 'color' => 'text-premium-red', 'glow' => 'group-hover:shadow-premium-red/15'],
                    ['icon' => 'fa-crown', 'name' => 'VIP Club', 'desc' => '6 tiers', 'color' => 'text-cyber-blue', 'glow' => 'group-hover:shadow-cyber-blue/15'],
                ];
            @endphp
            @foreach($ecosystem as $item)
                <a href="{{ url('/dashboard') }}" class="group glass-subtle rounded-2xl p-5 flex flex-col items-center text-center hover:border-white/10 transition-all duration-500 hover:-translate-y-1 hover:shadow-xl {{ $item['glow'] }}">
                    <div class="w-12 h-12 rounded-2xl bg-white/[0.04] flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-500">
                        <i class="fas {{ $item['icon'] }} text-xl {{ $item['color'] }}"></i>
                    </div>
                    <p class="text-xs font-bold text-white">{{ $item['name'] }}</p>
                    <p class="text-[9px] text-text-secondary mt-0.5">{{ $item['desc'] }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>


{{-- ================================================================
     SECTION 2: SEGYRIC AI ASSISTANT — Floating Widget
     ================================================================ --}}
<div
    x-data="{ aiOpen: false, aiMessages: [{ role: 'ai', text: 'Hey! I\'m SEGYRIC AI. Ask me for match analysis, bet suggestions, or risk assessments.' }], aiInput: '' }"
    class="fixed bottom-24 lg:bottom-8 right-4 lg:right-8 z-50"
>
    {{-- Chat Panel --}}
    <div
        x-show="aiOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-90 translate-y-4"
        class="mb-4 w-80 sm:w-96 glass-ultra rounded-3xl shadow-2xl shadow-black/50 overflow-hidden"
        x-cloak
    >
        {{-- Header --}}
        <div class="p-4 border-b border-white/[0.06] flex items-center justify-between bg-gradient-to-r from-accent/5 to-cyber-blue/5">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-accent to-cyber-blue flex items-center justify-center">
                    <i class="fas fa-robot text-deep-space text-sm"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-white">SEGYRIC AI</p>
                    <p class="text-[9px] text-accent font-mono">ONLINE • v2.4</p>
                </div>
            </div>
            <button @click="aiOpen = false" class="text-text-secondary hover:text-white transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>

        {{-- Messages --}}
        <div class="p-4 h-64 overflow-y-auto space-y-3 no-scrollbar">
            <template x-for="(msg, idx) in aiMessages" :key="idx">
                <div :class="msg.role === 'ai' ? 'flex justify-start' : 'flex justify-end'">
                    <div :class="msg.role === 'ai'
                        ? 'bg-white/[0.04] border border-white/[0.06] text-white rounded-2xl rounded-tl-md'
                        : 'bg-accent/15 border border-accent/20 text-white rounded-2xl rounded-tr-md'"
                        class="px-4 py-2.5 max-w-[85%] text-xs leading-relaxed" x-text="msg.text">
                    </div>
                </div>
            </template>
        </div>

        {{-- Suggestion Chips --}}
        <div class="px-4 pb-2 flex flex-wrap gap-1.5">
            @foreach(['Match analysis', 'Best bets today', 'Risk assessment'] as $chip)
                <button @click="aiInput = '{{ $chip }}'; aiMessages.push({role:'user',text:'{{ $chip }}'}); setTimeout(()=>aiMessages.push({role:'ai',text:'Based on current data, I recommend focusing on Premier League matches today. High-value opportunity: Arsenal to win @ 2.10 with 87% confidence.'}),800); aiInput=''" class="px-3 py-1.5 rounded-xl bg-white/[0.04] border border-white/[0.06] text-[9px] text-text-secondary hover:text-accent hover:border-accent/20 transition-all">
                    {{ $chip }}
                </button>
            @endforeach
        </div>

        {{-- Input --}}
        <div class="p-3 border-t border-white/[0.06]">
            <div class="relative flex items-center">
                <input
                    type="text"
                    placeholder="Ask SEGYRIC AI..."
                    x-model="aiInput"
                    @keyup.enter="if(aiInput.trim()){aiMessages.push({role:'user',text:aiInput}); let q=aiInput; aiInput=''; setTimeout(()=>aiMessages.push({role:'ai',text:'Analyzing: ' + q + '. Based on our models, I suggest reviewing the live odds for high-value selections.'}),1000)}"
                    class="w-full pl-4 pr-10 py-3 rounded-xl input-dark text-xs"
                >
                <button @click="if(aiInput.trim()){aiMessages.push({role:'user',text:aiInput}); let q=aiInput; aiInput=''; setTimeout(()=>aiMessages.push({role:'ai',text:'Great question! Let me analyze current form data and provide a recommendation.'}),1000)}" class="absolute right-3 text-accent hover:text-white transition-colors">
                    <i class="fas fa-paper-plane text-xs"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- Floating Toggle Button --}}
    <button
        @click="aiOpen = !aiOpen"
        class="w-14 h-14 rounded-2xl bg-gradient-to-br from-accent to-cyber-blue shadow-xl shadow-accent/30 hover:shadow-accent/50 flex items-center justify-center text-deep-space transition-all duration-300 hover:scale-105 active:scale-95"
    >
        <i class="fas fa-robot text-xl" x-show="!aiOpen"></i>
        <i class="fas fa-times text-xl" x-show="aiOpen" x-cloak></i>
    </button>
</div>

@endsection
