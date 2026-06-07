{{-- ============================================================ --}}
{{-- SEGYRIC BET — User Dashboard                                --}}
{{-- ============================================================ --}}

@extends('layouts.app')

@section('title', 'Dashboard — SEGYRIC BET')
@section('meta_description', 'Manage your bets, wallet, and transactions on SEGYRIC BET.')

@section('content')

<div class="flex min-h-[calc(100vh-4rem)]">

    {{-- Sidebar --}}
    @include('layouts.sidebar')

    {{-- Main Dashboard Content --}}
    <div class="flex-1 overflow-y-auto">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

            {{-- Dashboard Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 animate-fade-in">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-display font-bold text-white">
                        Good Evening, <span class="gradient-text">Segyric</span> 👋
                    </h1>
                    <p class="text-sm text-gray-400 mt-1">Here's your betting overview for today</p>
                </div>
                <div class="flex items-center gap-3">
                    <button class="px-4 py-2.5 rounded-xl btn-primary text-sm font-bold flex items-center gap-2">
                        <i class="fas fa-plus text-xs"></i> Quick Deposit
                    </button>
                    <button class="p-2.5 rounded-xl bg-white/5 border border-white/5 text-gray-400 hover:text-accent hover:border-accent/30 transition-smooth relative">
                        <i class="fas fa-bell text-sm"></i>
                        <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-red-500 text-white text-[8px] font-bold flex items-center justify-center">3</span>
                    </button>
                </div>
            </div>

            {{-- =================== STATS CARDS =================== --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8 animate-fade-in" style="animation-delay: 0.1s;">

                {{-- Wallet Balance --}}
                <div class="bet-card rounded-2xl p-5 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-accent/5 rounded-full blur-2xl group-hover:bg-accent/10 transition-smooth"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-10 h-10 rounded-xl bg-accent/10 flex items-center justify-center">
                                <i class="fas fa-wallet text-accent text-sm"></i>
                            </div>
                            <span class="text-[10px] text-accent font-semibold px-2 py-0.5 rounded-full bg-accent/10">+12.5%</span>
                        </div>
                        <p class="text-xs text-gray-400 mb-1">Total Balance</p>
                        <p class="text-2xl font-display font-bold text-white">₦125,430<span class="text-sm text-gray-400">.50</span></p>
                        <div class="flex gap-2 mt-3">
                            <button class="flex-1 py-1.5 rounded-lg bg-accent/10 text-accent text-[10px] font-bold hover:bg-accent/20 transition-smooth">Deposit</button>
                            <button class="flex-1 py-1.5 rounded-lg bg-white/5 text-gray-400 text-[10px] font-bold hover:bg-white/10 transition-smooth">Withdraw</button>
                        </div>
                    </div>
                </div>

                {{-- Total Bets --}}
                <div class="bet-card rounded-2xl p-5 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-neon-blue/5 rounded-full blur-2xl group-hover:bg-neon-blue/10 transition-smooth"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-10 h-10 rounded-xl bg-neon-blue/10 flex items-center justify-center">
                                <i class="fas fa-ticket-alt text-neon-blue text-sm"></i>
                            </div>
                            <span class="text-[10px] text-neon-blue font-semibold px-2 py-0.5 rounded-full bg-neon-blue/10">This Month</span>
                        </div>
                        <p class="text-xs text-gray-400 mb-1">Total Bets</p>
                        <p class="text-2xl font-display font-bold text-white">247</p>
                        <p class="text-[10px] text-gray-500 mt-3">
                            <i class="fas fa-arrow-up text-accent mr-1"></i>
                            <span class="text-accent">+18</span> from last month
                        </p>
                    </div>
                </div>

                {{-- Winning Bets --}}
                <div class="bet-card rounded-2xl p-5 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-green-500/5 rounded-full blur-2xl group-hover:bg-green-500/10 transition-smooth"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-10 h-10 rounded-xl bg-green-500/10 flex items-center justify-center">
                                <i class="fas fa-trophy text-green-500 text-sm"></i>
                            </div>
                            <span class="text-[10px] text-green-400 font-semibold px-2 py-0.5 rounded-full bg-green-500/10">68% Win</span>
                        </div>
                        <p class="text-xs text-gray-400 mb-1">Won Bets</p>
                        <p class="text-2xl font-display font-bold text-white">168</p>
                        <p class="text-[10px] text-gray-500 mt-3">
                            <i class="fas fa-chart-line text-green-500 mr-1"></i>
                            <span class="text-green-400">₦892,500</span> total winnings
                        </p>
                    </div>
                </div>

                {{-- Active / Pending --}}
                <div class="bet-card rounded-2xl p-5 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-yellow-500/5 rounded-full blur-2xl group-hover:bg-yellow-500/10 transition-smooth"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-10 h-10 rounded-xl bg-yellow-500/10 flex items-center justify-center">
                                <i class="fas fa-clock text-yellow-500 text-sm"></i>
                            </div>
                            <span class="live-dot"></span>
                        </div>
                        <p class="text-xs text-gray-400 mb-1">Active Bets</p>
                        <p class="text-2xl font-display font-bold text-white">5</p>
                        <p class="text-[10px] text-gray-500 mt-3">
                            <i class="fas fa-coins text-yellow-500 mr-1"></i>
                            <span class="text-yellow-400">₦15,000</span> at stake
                        </p>
                    </div>
                </div>
            </div>

            {{-- =================== MAIN CONTENT GRID =================== --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                {{-- ========== RECENT BETS TABLE (2/3 width) ========== --}}
                <div class="lg:col-span-2 bet-card rounded-2xl overflow-hidden animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="flex items-center justify-between p-5 border-b border-white/5">
                        <h3 class="text-sm font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-history text-accent text-xs"></i> Recent Bets
                        </h3>
                        <a href="#" class="text-[10px] text-accent font-semibold hover:underline uppercase tracking-wider">View All</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-white/5">
                                    <th class="text-left text-[10px] text-gray-500 uppercase tracking-wider font-semibold px-5 py-3">Match</th>
                                    <th class="text-left text-[10px] text-gray-500 uppercase tracking-wider font-semibold px-3 py-3">Type</th>
                                    <th class="text-right text-[10px] text-gray-500 uppercase tracking-wider font-semibold px-3 py-3">Odds</th>
                                    <th class="text-right text-[10px] text-gray-500 uppercase tracking-wider font-semibold px-3 py-3">Stake</th>
                                    <th class="text-right text-[10px] text-gray-500 uppercase tracking-wider font-semibold px-5 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/[0.03]">
                                @php
                                    $bets = [
                                        ['match' => 'Arsenal vs Liverpool', 'type' => 'Over 2.5', 'odds' => '1.75', 'stake' => '₦5,000', 'status' => 'won', 'return' => '₦8,750'],
                                        ['match' => 'Real Madrid vs Barca', 'type' => '1X', 'odds' => '1.35', 'stake' => '₦10,000', 'status' => 'won', 'return' => '₦13,500'],
                                        ['match' => 'Bayern vs Dortmund', 'type' => 'BTTS', 'odds' => '1.80', 'stake' => '₦3,000', 'status' => 'lost', 'return' => '₦0'],
                                        ['match' => 'PSG vs Lyon', 'type' => 'Home Win', 'odds' => '1.45', 'stake' => '₦8,000', 'status' => 'pending', 'return' => '-'],
                                        ['match' => 'Milan vs Inter', 'type' => 'Draw', 'odds' => '3.20', 'stake' => '₦2,000', 'status' => 'pending', 'return' => '-'],
                                        ['match' => 'Chelsea vs Spurs', 'type' => 'Over 1.5', 'odds' => '1.40', 'stake' => '₦15,000', 'status' => 'won', 'return' => '₦21,000'],
                                    ];
                                @endphp
                                @foreach ($bets as $bet)
                                    <tr class="hover:bg-white/[0.02] transition-colors">
                                        <td class="px-5 py-3.5">
                                            <p class="text-sm font-medium text-white">{{ $bet['match'] }}</p>
                                            <p class="text-[10px] text-gray-500 mt-0.5"><i class="fas fa-futbol mr-1"></i>Football</p>
                                        </td>
                                        <td class="px-3 py-3.5">
                                            <span class="text-xs text-gray-300 font-medium">{{ $bet['type'] }}</span>
                                        </td>
                                        <td class="px-3 py-3.5 text-right">
                                            <span class="text-xs text-accent font-bold">{{ $bet['odds'] }}</span>
                                        </td>
                                        <td class="px-3 py-3.5 text-right">
                                            <span class="text-xs text-white font-medium">{{ $bet['stake'] }}</span>
                                        </td>
                                        <td class="px-5 py-3.5 text-right">
                                            @if($bet['status'] === 'won')
                                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-green-400 px-2.5 py-1 rounded-full bg-green-500/10">
                                                    <i class="fas fa-check-circle text-[8px]"></i> WON
                                                </span>
                                            @elseif($bet['status'] === 'lost')
                                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-red-400 px-2.5 py-1 rounded-full bg-red-500/10">
                                                    <i class="fas fa-times-circle text-[8px]"></i> LOST
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-yellow-400 px-2.5 py-1 rounded-full bg-yellow-500/10">
                                                    <i class="fas fa-clock text-[8px]"></i> PENDING
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ========== RIGHT COLUMN (1/3 width) ========== --}}
                <div class="space-y-6">

                    {{-- Live Matches Widget --}}
                    <div class="bet-card rounded-2xl overflow-hidden animate-fade-in" style="animation-delay: 0.3s;">
                        <div class="flex items-center justify-between p-4 border-b border-white/5">
                            <h3 class="text-sm font-semibold text-white flex items-center gap-2">
                                <span class="live-dot"></span> Live Now
                            </h3>
                            <span class="text-[10px] text-gray-500">3 matches</span>
                        </div>
                        <div class="divide-y divide-white/[0.03]">
                            @php
                                $liveMatches = [
                                    ['home' => 'Arsenal', 'away' => 'Liverpool', 'scoreH' => 2, 'scoreA' => 1, 'time' => "72'"],
                                    ['home' => 'PSG', 'away' => 'Lyon', 'scoreH' => 0, 'scoreA' => 0, 'time' => "15'"],
                                    ['home' => 'Bayern', 'away' => 'Dortmund', 'scoreH' => 3, 'scoreA' => 2, 'time' => "88'"],
                                ];
                            @endphp
                            @foreach ($liveMatches as $lm)
                                <div class="p-4 hover:bg-white/[0.02] transition-colors cursor-pointer">
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span class="text-[10px] text-red-400 font-semibold uppercase">
                                            <span class="live-dot mr-1" style="width:5px;height:5px;"></span> {{ $lm['time'] }}
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1">
                                            <p class="text-xs font-medium text-white">{{ $lm['home'] }}</p>
                                            <p class="text-xs font-medium text-white mt-1">{{ $lm['away'] }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-bold text-white">{{ $lm['scoreH'] }}</p>
                                            <p class="text-sm font-bold text-white mt-0.5">{{ $lm['scoreA'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="p-3 border-t border-white/5">
                            <a href="#" class="block w-full py-2 rounded-xl bg-white/5 text-center text-[10px] text-gray-400 font-semibold hover:bg-white/10 hover:text-accent transition-smooth">
                                View All Live Matches <i class="fas fa-arrow-right ml-1 text-[8px]"></i>
                            </a>
                        </div>
                    </div>

                    {{-- User Profile Widget --}}
                    <div class="bet-card rounded-2xl p-5 animate-fade-in" style="animation-delay: 0.4s;">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-accent to-neon-blue flex items-center justify-center shadow-lg shadow-accent/20">
                                <span class="text-sm font-bold text-primary">SU</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-white">Segyric User</p>
                                <p class="text-[10px] text-gray-400 truncate">user@segyricbet.com</p>
                            </div>
                            <a href="#" class="p-1.5 rounded-lg text-gray-500 hover:text-accent hover:bg-accent/5 transition-smooth">
                                <i class="fas fa-pen text-xs"></i>
                            </a>
                        </div>

                        <div class="grid grid-cols-3 gap-2">
                            <div class="text-center p-2 rounded-xl bg-white/[0.03]">
                                <p class="text-sm font-bold text-white">3</p>
                                <p class="text-[9px] text-gray-500">VIP Level</p>
                            </div>
                            <div class="text-center p-2 rounded-xl bg-white/[0.03]">
                                <p class="text-sm font-bold text-accent">68%</p>
                                <p class="text-[9px] text-gray-500">Win Rate</p>
                            </div>
                            <div class="text-center p-2 rounded-xl bg-white/[0.03]">
                                <p class="text-sm font-bold text-white">247</p>
                                <p class="text-[9px] text-gray-500">Total Bets</p>
                            </div>
                        </div>
                    </div>

                    {{-- Notifications Panel --}}
                    <div class="bet-card rounded-2xl overflow-hidden animate-fade-in" style="animation-delay: 0.5s;">
                        <div class="flex items-center justify-between p-4 border-b border-white/5">
                            <h3 class="text-sm font-semibold text-white flex items-center gap-2">
                                <i class="fas fa-bell text-accent text-xs"></i> Notifications
                            </h3>
                            <span class="text-[10px] px-2 py-0.5 rounded-full bg-red-500/10 text-red-400 font-bold">3 new</span>
                        </div>
                        <div class="divide-y divide-white/[0.03]">
                            <div class="p-4 hover:bg-white/[0.02] transition-colors">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-green-500/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <i class="fas fa-check text-green-500 text-[10px]"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs text-white font-medium">Bet Won! 🎉</p>
                                        <p class="text-[10px] text-gray-400 mt-0.5">Arsenal vs Liverpool — Over 2.5 Goals</p>
                                        <p class="text-[10px] text-gray-500 mt-1">2 minutes ago</p>
                                    </div>
                                </div>
                            </div>
                            <div class="p-4 hover:bg-white/[0.02] transition-colors">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-accent/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <i class="fas fa-gift text-accent text-[10px]"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs text-white font-medium">New Promotion Available</p>
                                        <p class="text-[10px] text-gray-400 mt-0.5">Get 200% boost on accumulators</p>
                                        <p class="text-[10px] text-gray-500 mt-1">1 hour ago</p>
                                    </div>
                                </div>
                            </div>
                            <div class="p-4 hover:bg-white/[0.02] transition-colors">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-neon-blue/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <i class="fas fa-arrow-down text-neon-blue text-[10px]"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs text-white font-medium">Deposit Confirmed</p>
                                        <p class="text-[10px] text-gray-400 mt-0.5">₦50,000 added to your wallet</p>
                                        <p class="text-[10px] text-gray-500 mt-1">3 hours ago</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- =================== ANALYTICS & TRANSACTIONS =================== --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

                {{-- Betting Analytics Chart Placeholder --}}
                <div class="bet-card rounded-2xl p-5 animate-fade-in" style="animation-delay: 0.3s;">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-sm font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-chart-line text-accent text-xs"></i> Betting Analytics
                        </h3>
                        <div class="flex gap-1">
                            <button class="px-2.5 py-1 rounded-lg text-[10px] font-semibold bg-accent/10 text-accent">7D</button>
                            <button class="px-2.5 py-1 rounded-lg text-[10px] font-semibold text-gray-500 hover:bg-white/5 transition-smooth">30D</button>
                            <button class="px-2.5 py-1 rounded-lg text-[10px] font-semibold text-gray-500 hover:bg-white/5 transition-smooth">90D</button>
                        </div>
                    </div>

                    {{-- Chart Placeholder (Visual bars) --}}
                    <div class="flex items-end gap-2 h-40 mb-3">
                        @php $chartData = [40, 65, 45, 80, 55, 70, 90]; $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']; @endphp
                        @foreach ($chartData as $index => $value)
                            <div class="flex-1 flex flex-col items-center gap-1">
                                <div class="w-full rounded-t-lg transition-all duration-500 hover:opacity-80"
                                    style="height: {{ $value }}%; background: linear-gradient(180deg, #00ff88, rgba(0,255,136,0.2));">
                                </div>
                                <span class="text-[9px] text-gray-500">{{ $days[$index] }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-3 gap-3 pt-3 border-t border-white/5">
                        <div class="text-center">
                            <p class="text-xs font-bold text-white">₦45,200</p>
                            <p class="text-[9px] text-gray-500">Total Staked</p>
                        </div>
                        <div class="text-center">
                            <p class="text-xs font-bold text-accent">₦68,750</p>
                            <p class="text-[9px] text-gray-500">Total Returns</p>
                        </div>
                        <div class="text-center">
                            <p class="text-xs font-bold text-green-400">+₦23,550</p>
                            <p class="text-[9px] text-gray-500">Net Profit</p>
                        </div>
                    </div>
                </div>

                {{-- Recent Transactions --}}
                <div class="bet-card rounded-2xl overflow-hidden animate-fade-in" style="animation-delay: 0.4s;">
                    <div class="flex items-center justify-between p-5 border-b border-white/5">
                        <h3 class="text-sm font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-exchange-alt text-accent text-xs"></i> Transactions
                        </h3>
                        <a href="#" class="text-[10px] text-accent font-semibold hover:underline uppercase tracking-wider">View All</a>
                    </div>
                    <div class="divide-y divide-white/[0.03]">
                        @php
                            $transactions = [
                                ['type' => 'deposit', 'amount' => '+₦50,000', 'method' => 'Bank Transfer', 'time' => '3 hours ago', 'icon' => 'fa-arrow-down', 'color' => 'green'],
                                ['type' => 'bet', 'amount' => '-₦5,000', 'method' => 'Arsenal vs Liverpool', 'time' => '5 hours ago', 'icon' => 'fa-ticket-alt', 'color' => 'blue'],
                                ['type' => 'win', 'amount' => '+₦8,750', 'method' => 'Bet Won — Over 2.5', 'time' => '6 hours ago', 'icon' => 'fa-trophy', 'color' => 'accent'],
                                ['type' => 'withdraw', 'amount' => '-₦20,000', 'method' => 'Bank Withdrawal', 'time' => 'Yesterday', 'icon' => 'fa-arrow-up', 'color' => 'red'],
                                ['type' => 'deposit', 'amount' => '+₦25,000', 'method' => 'Card Payment', 'time' => '2 days ago', 'icon' => 'fa-arrow-down', 'color' => 'green'],
                            ];
                        @endphp
                        @foreach ($transactions as $tx)
                            <div class="flex items-center gap-3 p-4 hover:bg-white/[0.02] transition-colors">
                                <div class="w-9 h-9 rounded-xl bg-{{ $tx['color'] === 'accent' ? 'accent' : ($tx['color'] === 'green' ? 'green-500' : ($tx['color'] === 'blue' ? 'blue-500' : 'red-500')) }}/10 flex items-center justify-center flex-shrink-0">
                                    <i class="fas {{ $tx['icon'] }} text-{{ $tx['color'] === 'accent' ? 'accent' : ($tx['color'] === 'green' ? 'green-500' : ($tx['color'] === 'blue' ? 'blue-400' : 'red-400')) }} text-xs"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-medium text-white capitalize">{{ $tx['type'] }}</p>
                                    <p class="text-[10px] text-gray-500 truncate">{{ $tx['method'] }}</p>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <p class="text-xs font-bold {{ str_starts_with($tx['amount'], '+') ? 'text-green-400' : 'text-red-400' }}">{{ $tx['amount'] }}</p>
                                    <p class="text-[10px] text-gray-500">{{ $tx['time'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- =================== QUICK ACTIONS =================== --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 animate-fade-in" style="animation-delay: 0.5s;">
                <a href="#" class="bet-card rounded-2xl p-4 text-center group cursor-pointer">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-accent/10 flex items-center justify-center mb-3 group-hover:scale-110 group-hover:bg-accent/20 transition-all duration-300">
                        <i class="fas fa-plus-circle text-accent text-lg"></i>
                    </div>
                    <p class="text-xs font-semibold text-white">Deposit</p>
                    <p class="text-[10px] text-gray-500 mt-0.5">Add funds</p>
                </a>
                <a href="#" class="bet-card rounded-2xl p-4 text-center group cursor-pointer">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-neon-blue/10 flex items-center justify-center mb-3 group-hover:scale-110 group-hover:bg-neon-blue/20 transition-all duration-300">
                        <i class="fas fa-paper-plane text-neon-blue text-lg"></i>
                    </div>
                    <p class="text-xs font-semibold text-white">Withdraw</p>
                    <p class="text-[10px] text-gray-500 mt-0.5">Cash out</p>
                </a>
                <a href="{{ url('/') }}" class="bet-card rounded-2xl p-4 text-center group cursor-pointer">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-neon-purple/10 flex items-center justify-center mb-3 group-hover:scale-110 group-hover:bg-neon-purple/20 transition-all duration-300">
                        <i class="fas fa-futbol text-neon-purple text-lg"></i>
                    </div>
                    <p class="text-xs font-semibold text-white">Place Bet</p>
                    <p class="text-[10px] text-gray-500 mt-0.5">Browse matches</p>
                </a>
                <a href="#" class="bet-card rounded-2xl p-4 text-center group cursor-pointer">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-yellow-500/10 flex items-center justify-center mb-3 group-hover:scale-110 group-hover:bg-yellow-500/20 transition-all duration-300">
                        <i class="fas fa-headset text-yellow-500 text-lg"></i>
                    </div>
                    <p class="text-xs font-semibold text-white">Support</p>
                    <p class="text-[10px] text-gray-500 mt-0.5">Get help</p>
                </a>
            </div>

        </div>
    </div>
</div>

@endsection
