{{-- ============================================================ --}}
{{-- SEGYRIC BET — Homepage                                      --}}
{{-- ============================================================ --}}

@extends('layouts.app')

@section('title', 'SEGYRIC BET — Premium Sports Betting Platform')
@section('meta_description', 'Join SEGYRIC BET for the best sports betting experience. Live matches, competitive odds, instant payouts, and massive bonuses.')

@section('content')

{{-- ======================== HERO SECTION ======================== --}}
<section class="relative min-h-[85vh] flex items-center overflow-hidden">
    {{-- Animated Hero Background --}}
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-br from-primary via-navy to-primary"></div>
        <div class="absolute top-1/4 left-1/4 w-[500px] h-[500px] bg-accent/10 rounded-full blur-[120px] animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[400px] h-[400px] bg-neon-blue/10 rounded-full blur-[100px] animate-float" style="animation-delay: 3s;"></div>
        <div class="absolute top-1/2 left-1/2 w-[300px] h-[300px] bg-neon-purple/8 rounded-full blur-[80px] animate-float" style="animation-delay: 5s;"></div>
        {{-- Grid overlay --}}
        <div class="absolute inset-0 bg-grid opacity-30"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            {{-- Hero Content --}}
            <div class="text-center lg:text-left animate-fade-in">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-accent/10 border border-accent/20 text-accent text-xs font-semibold mb-6 animate-bounce-subtle">
                    <span class="live-dot"></span> LIVE NOW — 248 matches available
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-display font-black leading-tight mb-6">
                    <span class="text-white">Bet Smarter.</span><br>
                    <span class="gradient-text">Win Bigger.</span>
                </h1>
                <p class="text-gray-400 text-base sm:text-lg max-w-xl mx-auto lg:mx-0 mb-8 leading-relaxed">
                    Experience premium sports betting with the best odds, live streaming, instant payouts, and a ₦100,000 welcome bonus on your first deposit.
                </p>
                <div class="flex flex-col sm:flex-row items-center gap-4 justify-center lg:justify-start">
                    <a href="{{ url('/signup') }}" class="w-full sm:w-auto px-8 py-4 rounded-2xl btn-primary text-base font-bold inline-flex items-center justify-center gap-2 animate-glow">
                        <i class="fas fa-rocket"></i> Start Betting Now
                    </a>
                    <a href="#live" class="w-full sm:w-auto px-8 py-4 rounded-2xl text-base font-semibold text-gray-300 border border-white/10 hover:border-accent/30 hover:text-accent inline-flex items-center justify-center gap-2 transition-smooth">
                        <i class="fas fa-play-circle"></i> Watch Live
                    </a>
                </div>

                {{-- Trust Badges --}}
                <div class="flex items-center gap-6 mt-10 justify-center lg:justify-start">
                    <div class="text-center">
                        <p class="text-2xl font-bold text-white">50K+</p>
                        <p class="text-xs text-gray-500">Active Users</p>
                    </div>
                    <div class="w-px h-10 bg-white/10"></div>
                    <div class="text-center">
                        <p class="text-2xl font-bold text-accent">₦2B+</p>
                        <p class="text-xs text-gray-500">Won Daily</p>
                    </div>
                    <div class="w-px h-10 bg-white/10"></div>
                    <div class="text-center">
                        <p class="text-2xl font-bold text-white">99.9%</p>
                        <p class="text-xs text-gray-500">Uptime</p>
                    </div>
                </div>
            </div>

            {{-- Hero Card — Featured Match --}}
            <div class="hidden lg:block animate-fade-in" style="animation-delay: 0.3s;">
                <div class="relative">
                    {{-- Glow effect behind card --}}
                    <div class="absolute -inset-4 bg-gradient-to-r from-accent/20 via-neon-blue/20 to-neon-purple/20 rounded-3xl blur-2xl opacity-40"></div>

                    <div class="relative bet-card rounded-3xl p-6 neon-border">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2">
                                <span class="live-dot"></span>
                                <span class="text-xs font-semibold text-red-400 uppercase tracking-wider">Live — 67'</span>
                            </div>
                            <span class="text-xs text-gray-500"><i class="fas fa-futbol mr-1"></i> UEFA Champions League</span>
                        </div>

                        <div class="flex items-center justify-between mb-6">
                            {{-- Team 1 --}}
                            <div class="text-center flex-1">
                                <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-red-500/20 to-red-900/20 flex items-center justify-center mb-2 border border-red-500/10">
                                    <span class="text-2xl">🔴</span>
                                </div>
                                <p class="text-sm font-semibold text-white">Man United</p>
                                <p class="text-xs text-gray-500">Home</p>
                            </div>

                            {{-- Score --}}
                            <div class="text-center px-6">
                                <div class="text-4xl font-display font-black text-white mb-1">
                                    2 <span class="text-accent">-</span> 1
                                </div>
                                <p class="text-[10px] text-gray-500 uppercase tracking-widest">2nd Half</p>
                            </div>

                            {{-- Team 2 --}}
                            <div class="text-center flex-1">
                                <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-blue-500/20 to-blue-900/20 flex items-center justify-center mb-2 border border-blue-500/10">
                                    <span class="text-2xl">🔵</span>
                                </div>
                                <p class="text-sm font-semibold text-white">Chelsea</p>
                                <p class="text-xs text-gray-500">Away</p>
                            </div>
                        </div>

                        {{-- Odds Buttons --}}
                        <div class="grid grid-cols-3 gap-2 mb-4">
                            <button class="odds-btn py-3 rounded-xl text-center group">
                                <p class="text-[10px] text-gray-500 mb-0.5">Home</p>
                                <p class="text-sm font-bold text-accent group-hover:text-white">1.85</p>
                            </button>
                            <button class="odds-btn py-3 rounded-xl text-center group">
                                <p class="text-[10px] text-gray-500 mb-0.5">Draw</p>
                                <p class="text-sm font-bold text-accent group-hover:text-white">3.40</p>
                            </button>
                            <button class="odds-btn py-3 rounded-xl text-center group">
                                <p class="text-[10px] text-gray-500 mb-0.5">Away</p>
                                <p class="text-sm font-bold text-accent group-hover:text-white">4.20</p>
                            </button>
                        </div>

                        <button class="w-full py-3 rounded-xl btn-primary text-sm font-bold">
                            Place Bet <i class="fas fa-arrow-right ml-1"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =================== SPORTS CATEGORIES BAR =================== --}}
<section class="border-y border-white/5 bg-secondary/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-1 py-3 overflow-x-auto no-scrollbar" id="sports">
            @php
                $sports = [
                    ['icon' => 'fa-futbol', 'name' => 'Football', 'count' => 342],
                    ['icon' => 'fa-basketball-ball', 'name' => 'Basketball', 'count' => 89],
                    ['icon' => 'fa-table-tennis', 'name' => 'Tennis', 'count' => 156],
                    ['icon' => 'fa-baseball-ball', 'name' => 'Cricket', 'count' => 45],
                    ['icon' => 'fa-hockey-puck', 'name' => 'Ice Hockey', 'count' => 67],
                    ['icon' => 'fa-football-ball', 'name' => 'Am. Football', 'count' => 34],
                    ['icon' => 'fa-gamepad', 'name' => 'Esports', 'count' => 78],
                    ['icon' => 'fa-volleyball-ball', 'name' => 'Volleyball', 'count' => 23],
                    ['icon' => 'fa-fist-raised', 'name' => 'Boxing', 'count' => 12],
                ];
            @endphp
            @foreach ($sports as $index => $sport)
                <a href="#" class="flex-shrink-0 flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium transition-smooth
                    {{ $index === 0 ? 'bg-accent/10 text-accent border border-accent/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                    <i class="fas {{ $sport['icon'] }} text-xs"></i>
                    <span>{{ $sport['name'] }}</span>
                    <span class="text-[10px] {{ $index === 0 ? 'text-accent/60' : 'text-gray-600' }}">({{ $sport['count'] }})</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- =================== LIVE MATCHES SECTION =================== --}}
<section class="section-padding" id="live">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div class="flex items-center justify-between mb-8 animate-on-scroll">
            <div>
                <h2 class="text-2xl sm:text-3xl font-display font-bold text-white flex items-center gap-3">
                    <span class="live-dot"></span> Live Matches
                </h2>
                <p class="text-sm text-gray-400 mt-1">Bet on matches happening right now</p>
            </div>
            <a href="#" class="text-accent text-sm font-semibold hover:underline hidden sm:block">
                View All <i class="fas fa-arrow-right ml-1 text-xs"></i>
            </a>
        </div>

        {{-- Match Cards Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @php
                $matches = [
                    [
                        'league' => 'Premier League', 'time' => '72\'', 'live' => true,
                        'home' => 'Arsenal', 'away' => 'Liverpool',
                        'homeScore' => 2, 'awayScore' => 2,
                        'odds' => ['2.10', '3.25', '3.50'],
                        'homeEmoji' => '🔴', 'awayEmoji' => '🔴',
                    ],
                    [
                        'league' => 'La Liga', 'time' => '45+2\'', 'live' => true,
                        'home' => 'Real Madrid', 'away' => 'Barcelona',
                        'homeScore' => 1, 'awayScore' => 0,
                        'odds' => ['1.65', '3.80', '5.25'],
                        'homeEmoji' => '⚪', 'awayEmoji' => '🔵',
                    ],
                    [
                        'league' => 'Serie A', 'time' => '23\'', 'live' => true,
                        'home' => 'AC Milan', 'away' => 'Inter Milan',
                        'homeScore' => 0, 'awayScore' => 1,
                        'odds' => ['3.10', '3.20', '2.30'],
                        'homeEmoji' => '🔴', 'awayEmoji' => '🔵',
                    ],
                    [
                        'league' => 'Bundesliga', 'time' => '88\'', 'live' => true,
                        'home' => 'Bayern Munich', 'away' => 'Dortmund',
                        'homeScore' => 3, 'awayScore' => 1,
                        'odds' => ['1.15', '8.50', '15.0'],
                        'homeEmoji' => '🔴', 'awayEmoji' => '🟡',
                    ],
                    [
                        'league' => 'Ligue 1', 'time' => '56\'', 'live' => true,
                        'home' => 'PSG', 'away' => 'Lyon',
                        'homeScore' => 2, 'awayScore' => 0,
                        'odds' => ['1.25', '5.50', '11.0'],
                        'homeEmoji' => '🔵', 'awayEmoji' => '⚪',
                    ],
                    [
                        'league' => 'Champions League', 'time' => '15:00', 'live' => false,
                        'home' => 'Juventus', 'away' => 'Man City',
                        'homeScore' => '-', 'awayScore' => '-',
                        'odds' => ['2.80', '3.20', '2.60'],
                        'homeEmoji' => '⚪', 'awayEmoji' => '🔵',
                    ],
                ];
            @endphp

            @foreach ($matches as $match)
                <div class="bet-card rounded-2xl p-4 animate-on-scroll">
                    {{-- Match Header --}}
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            @if($match['live'])
                                <span class="live-dot"></span>
                                <span class="text-[10px] font-bold text-red-400 uppercase">LIVE</span>
                            @else
                                <i class="far fa-clock text-xs text-gray-500"></i>
                            @endif
                            <span class="text-xs text-gray-500">{{ $match['time'] }}</span>
                        </div>
                        <span class="text-[10px] text-gray-500 font-medium"><i class="fas fa-trophy mr-1 text-accent/40"></i>{{ $match['league'] }}</span>
                    </div>

                    {{-- Teams & Score --}}
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-base">{{ $match['homeEmoji'] }}</span>
                                <span class="text-sm font-semibold text-white">{{ $match['home'] }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-base">{{ $match['awayEmoji'] }}</span>
                                <span class="text-sm font-semibold text-white">{{ $match['away'] }}</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold {{ $match['live'] ? 'text-white' : 'text-gray-500' }}">{{ $match['homeScore'] }}</p>
                            <p class="text-lg font-bold {{ $match['live'] ? 'text-white' : 'text-gray-500' }}">{{ $match['awayScore'] }}</p>
                        </div>
                    </div>

                    {{-- Odds Row --}}
                    <div class="grid grid-cols-3 gap-2">
                        <button class="odds-btn py-2.5 rounded-xl text-center">
                            <p class="text-[9px] text-gray-500 mb-0.5">1</p>
                            <p class="text-xs font-bold text-accent">{{ $match['odds'][0] }}</p>
                        </button>
                        <button class="odds-btn py-2.5 rounded-xl text-center">
                            <p class="text-[9px] text-gray-500 mb-0.5">X</p>
                            <p class="text-xs font-bold text-accent">{{ $match['odds'][1] }}</p>
                        </button>
                        <button class="odds-btn py-2.5 rounded-xl text-center">
                            <p class="text-[9px] text-gray-500 mb-0.5">2</p>
                            <p class="text-xs font-bold text-accent">{{ $match['odds'][2] }}</p>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================== PROMOTIONAL BANNERS ================== --}}
<section class="py-8" id="promos">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 animate-on-scroll">
            {{-- Promo 1 --}}
            <div class="relative rounded-2xl overflow-hidden p-6 sm:p-8 bg-gradient-to-br from-accent/20 via-primary to-neon-blue/10 border border-accent/10 group hover:border-accent/30 transition-smooth">
                <div class="absolute top-0 right-0 w-40 h-40 bg-accent/10 rounded-full blur-3xl group-hover:bg-accent/20 transition-smooth"></div>
                <div class="relative">
                    <span class="inline-block px-3 py-1 rounded-full bg-accent/20 text-accent text-[10px] font-bold uppercase tracking-wider mb-3">Welcome Bonus</span>
                    <h3 class="text-2xl sm:text-3xl font-display font-black text-white mb-2">
                        Get <span class="text-accent">₦100,000</span> Free
                    </h3>
                    <p class="text-sm text-gray-400 mb-4">100% bonus on your first deposit. Start winning today!</p>
                    <a href="{{ url('/signup') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl btn-primary text-sm font-bold">
                        Claim Now <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>

            {{-- Promo 2 --}}
            <div class="relative rounded-2xl overflow-hidden p-6 sm:p-8 bg-gradient-to-br from-neon-purple/20 via-primary to-neon-blue/10 border border-neon-purple/10 group hover:border-neon-purple/30 transition-smooth">
                <div class="absolute top-0 right-0 w-40 h-40 bg-neon-purple/10 rounded-full blur-3xl group-hover:bg-neon-purple/20 transition-smooth"></div>
                <div class="relative">
                    <span class="inline-block px-3 py-1 rounded-full bg-neon-purple/20 text-neon-purple text-[10px] font-bold uppercase tracking-wider mb-3">Accumulator Boost</span>
                    <h3 class="text-2xl sm:text-3xl font-display font-black text-white mb-2">
                        Up to <span class="text-neon-purple">500%</span> Boost
                    </h3>
                    <p class="text-sm text-gray-400 mb-4">Stack your bets and multiply your winnings with accumulators.</p>
                    <a href="#" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-neon-purple text-white text-sm font-bold hover:shadow-lg hover:shadow-neon-purple/30 transition-smooth">
                        Learn More <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================== FEATURED BETS / TOP PICKS ================== --}}
<section class="section-padding">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8 animate-on-scroll">
            <div>
                <h2 class="text-2xl sm:text-3xl font-display font-bold text-white">
                    <i class="fas fa-fire text-orange-500 mr-2"></i> Top Picks
                </h2>
                <p class="text-sm text-gray-400 mt-1">Curated bets with the highest potential returns</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 animate-on-scroll">
            @php
                $picks = [
                    ['match' => 'Arsenal vs Liverpool', 'pick' => 'Over 2.5 Goals', 'odds' => '1.75', 'confidence' => 92, 'sport' => 'Football'],
                    ['match' => 'Lakers vs Warriors', 'pick' => 'Lakers Win', 'odds' => '2.10', 'confidence' => 78, 'sport' => 'Basketball'],
                    ['match' => 'Djokovic vs Alcaraz', 'pick' => 'Djokovic Win', 'odds' => '1.90', 'confidence' => 85, 'sport' => 'Tennis'],
                    ['match' => 'Man City vs PSG', 'pick' => 'Both Teams Score', 'odds' => '1.65', 'confidence' => 88, 'sport' => 'Football'],
                ];
            @endphp
            @foreach ($picks as $pick)
                <div class="bet-card rounded-2xl p-4 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-accent/5 rounded-full blur-2xl group-hover:bg-accent/10 transition-smooth"></div>
                    <div class="relative">
                        <span class="text-[10px] text-gray-500 font-medium"><i class="fas fa-futbol mr-1 text-accent/40"></i>{{ $pick['sport'] }}</span>
                        <h4 class="text-sm font-semibold text-white mt-1 mb-1">{{ $pick['match'] }}</h4>
                        <p class="text-xs text-accent font-medium mb-3">{{ $pick['pick'] }}</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-1.5">
                                <div class="w-full bg-white/5 rounded-full h-1.5 w-16">
                                    <div class="bg-accent h-1.5 rounded-full" style="width: {{ $pick['confidence'] }}%"></div>
                                </div>
                                <span class="text-[10px] text-gray-400">{{ $pick['confidence'] }}%</span>
                            </div>
                            <button class="odds-btn px-3 py-1.5 rounded-lg text-xs font-bold text-accent">
                                {{ $pick['odds'] }}
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================== STATISTICS SECTION ================== --}}
<section class="py-16 border-y border-white/5 bg-secondary/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 animate-on-scroll">
            <h2 class="text-2xl sm:text-3xl font-display font-bold text-white mb-3">
                Trusted by <span class="gradient-text">Thousands</span> of Bettors
            </h2>
            <p class="text-sm text-gray-400 max-w-lg mx-auto">Join a growing community of winners who trust SEGYRIC BET for the best betting experience.</p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 animate-on-scroll">
            @php
                $stats = [
                    ['icon' => 'fa-users', 'value' => '50,000+', 'label' => 'Active Bettors', 'color' => 'accent'],
                    ['icon' => 'fa-trophy', 'value' => '₦2B+', 'label' => 'Won This Month', 'color' => 'neon-blue'],
                    ['icon' => 'fa-futbol', 'value' => '10,000+', 'label' => 'Events Daily', 'color' => 'neon-purple'],
                    ['icon' => 'fa-bolt', 'value' => '< 30s', 'label' => 'Payout Speed', 'color' => 'yellow-500'],
                ];
            @endphp
            @foreach ($stats as $stat)
                <div class="bet-card rounded-2xl p-6 text-center group">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-{{ $stat['color'] }}/10 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas {{ $stat['icon'] }} text-{{ $stat['color'] }} text-xl"></i>
                    </div>
                    <p class="text-2xl sm:text-3xl font-display font-black text-white mb-1">{{ $stat['value'] }}</p>
                    <p class="text-xs text-gray-400">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================== TESTIMONIALS ================== --}}
<section class="section-padding">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10 animate-on-scroll">
            <h2 class="text-2xl sm:text-3xl font-display font-bold text-white mb-3">
                What Our <span class="text-accent">Winners</span> Say
            </h2>
            <p class="text-sm text-gray-400">Real stories from real bettors</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 animate-on-scroll">
            @php
                $testimonials = [
                    ['name' => 'Emeka O.', 'city' => 'Lagos', 'text' => 'Won ₦2.5M from a ₦5,000 accumulator bet. SEGYRIC BET has the best odds I\'ve ever seen. Payout was instant!', 'rating' => 5, 'amount' => '₦2,500,000'],
                    ['name' => 'Funke A.', 'city' => 'Abuja', 'text' => 'The live betting feature is incredible. I can watch matches and bet in real-time. Best platform in Nigeria!', 'rating' => 5, 'amount' => '₦850,000'],
                    ['name' => 'Chidi N.', 'city' => 'Port Harcourt', 'text' => 'Fast deposits, fast withdrawals, and amazing customer support. I\'ve tried many platforms but SEGYRIC is the best.', 'rating' => 4, 'amount' => '₦1,200,000'],
                ];
            @endphp
            @foreach ($testimonials as $t)
                <div class="bet-card rounded-2xl p-6 group">
                    <div class="flex items-center gap-1 mb-3">
                        @for ($i = 0; $i < $t['rating']; $i++)
                            <i class="fas fa-star text-yellow-500 text-xs"></i>
                        @endfor
                        @for ($i = $t['rating']; $i < 5; $i++)
                            <i class="fas fa-star text-gray-600 text-xs"></i>
                        @endfor
                    </div>
                    <p class="text-sm text-gray-300 leading-relaxed mb-4">"{{ $t['text'] }}"</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-accent/30 to-neon-blue/30 flex items-center justify-center">
                                <span class="text-xs font-bold text-white">{{ substr($t['name'], 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $t['name'] }}</p>
                                <p class="text-[10px] text-gray-500">{{ $t['city'] }}</p>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-accent">Won {{ $t['amount'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================== CTA SECTION ================== --}}
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl overflow-hidden p-8 sm:p-12 lg:p-16 text-center animate-on-scroll">
            <div class="absolute inset-0 bg-gradient-to-br from-accent/20 via-navy to-neon-blue/10"></div>
            <div class="absolute inset-0 bg-grid opacity-20"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[400px] h-[400px] bg-accent/10 rounded-full blur-[100px]"></div>

            <div class="relative">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-display font-black text-white mb-4">
                    Ready to <span class="gradient-text">Win Big?</span>
                </h2>
                <p class="text-gray-400 max-w-lg mx-auto mb-8">
                    Join 50,000+ winners on SEGYRIC BET. Get your ₦100,000 welcome bonus and start betting today.
                </p>
                <a href="{{ url('/signup') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl btn-primary text-base font-bold animate-glow">
                    <i class="fas fa-rocket"></i> Create Free Account
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
