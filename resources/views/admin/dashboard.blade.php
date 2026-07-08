{{-- ============================================================ --}}
{{-- SEGYRIC BET — Enterprise Admin Control Dashboard             --}}
{{-- ============================================================ --}}

@extends('layouts.app')

@section('title', 'Admin Control Dashboard — SEGYRIC BET')
@section('meta_description', 'Elite administration and risk control panel. Real-time wagers auditing, user verification management, and fraud detection feeds.')

@section('content')

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('adminDashboard', () => ({
            activeSection: 'analytics',
            suspiciousStakes: [
                { user: 'quick_stake24', amount: '₦2,500,000', match: 'AC Milan vs Chelsea FC', type: 'Duplicate IP', time: '16:05', status: 'FLAGGED' },
                { user: 'operator_bot9', amount: '₦4,800,000', match: 'Lakers vs Celtics', type: 'High Frequency', time: '16:04', status: 'PENDING' },
                { user: 'stake_whale_x', amount: '₦9,000,000', match: 'Man City vs Real Madrid', type: 'Large Bet Volume', time: '15:58', status: 'APPROVED' },
            ],
            fraudAlerts: [
                { id: 'AL-928', msg: 'Multiple accounts linked to hardware ID #DE829B', level: 'HIGH', time: '16:02' },
                { id: 'AL-927', msg: 'Deposit velocity threshold exceeded for card **** 9820', level: 'MODERATE', time: '15:55' },
                { id: 'AL-926', msg: 'Withdrawal request to unverified crypto node', level: 'HIGH', time: '15:42' },
            ],
            bonusPool: {
                allocated: '₦45,000,000',
                claimed: '₦28,450,000',
                remaining: '₦16,550,000'
            },
            
            initCharts() {
                const stakeCtx = document.getElementById('stakeChart')?.getContext('2d');
                if (stakeCtx) {
                    new Chart(stakeCtx, {
                        type: 'line',
                        data: {
                            labels: ['10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00'],
                            datasets: [
                                {
                                    label: 'Total Stakes Volume (₦M)',
                                    data: [12, 18, 15, 24, 32, 28, 45],
                                    borderColor: '#00FF88',
                                    backgroundColor: 'rgba(0, 255, 136, 0.05)',
                                    borderWidth: 2,
                                    fill: true,
                                    tension: 0.4
                                },
                                {
                                    label: 'Payouts (₦M)',
                                    data: [8, 12, 9, 16, 22, 19, 31],
                                    borderColor: '#FFD700',
                                    backgroundColor: 'rgba(255, 215, 0, 0.05)',
                                    borderWidth: 2,
                                    fill: true,
                                    tension: 0.4
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            plugins: { legend: { display: false } },
                            scales: {
                                x: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#A6B4D0' } },
                                y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#A6B4D0' } }
                            }
                        }
                    });
                }
            }
        }));
    });
</script>

<div 
    x-data="adminDashboard"
    x-init="setTimeout(() => initCharts(), 400)"
    class="flex flex-col lg:flex-row min-h-[calc(100vh-5rem)] bg-[#0B0F1A] text-white"
>

    {{-- Admin sidebar navigation --}}
    <aside class="w-full lg:w-64 bg-[#111827]/40 border-r border-white/5 flex flex-col flex-shrink-0">
        <div class="p-6 border-b border-white/5 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-accent to-[#00D9FF] flex items-center justify-center font-black text-[#0B0F1A]">
                SA
            </div>
            <div>
                <p class="text-xs font-bold text-white uppercase tracking-wider">SEGYRIC ADMIN</p>
                <p class="text-[9px] text-accent font-semibold">SECURE CONTROL NODE</p>
            </div>
        </div>

        <nav class="flex-1 p-4 space-y-1.5 text-xs">
            <button 
                @click="activeSection = 'analytics'"
                :class="activeSection === 'analytics' ? 'bg-accent/10 text-accent border-r-2 border-accent' : 'text-text-secondary hover:text-white hover:bg-white/5'"
                class="w-full py-3 px-4 rounded-xl flex items-center gap-3 text-left transition-all"
            >
                <i class="fas fa-chart-line w-4 text-center"></i> <span>Analytics & Revenue</span>
            </button>
            <button 
                @click="activeSection = 'risk'"
                :class="activeSection === 'risk' ? 'bg-accent/10 text-accent border-r-2 border-accent' : 'text-text-secondary hover:text-white hover:bg-white/5'"
                class="w-full py-3 px-4 rounded-xl flex items-center gap-3 text-left transition-all"
            >
                <i class="fas fa-shield-halved w-4 text-center"></i> <span>Risk Management</span>
            </button>
            <button 
                @click="activeSection = 'fraud'"
                :class="activeSection === 'fraud' ? 'bg-accent/10 text-accent border-r-2 border-accent' : 'text-text-secondary hover:text-white hover:bg-white/5'"
                class="w-full py-3 px-4 rounded-xl flex items-center gap-3 text-left transition-all"
            >
                <i class="fas fa-user-slash w-4 text-center"></i> <span>Fraud Detection</span>
            </button>
            <button 
                @click="activeSection = 'bonus'"
                :class="activeSection === 'bonus' ? 'bg-accent/10 text-accent border-r-2 border-accent' : 'text-text-secondary hover:text-white hover:bg-white/5'"
                class="w-full py-3 px-4 rounded-xl flex items-center gap-3 text-left transition-all"
            >
                <i class="fas fa-gift w-4 text-center"></i> <span>Bonus Management</span>
            </button>
        </nav>
    </aside>

    {{-- Main Content Area --}}
    <main class="flex-1 p-6 lg:p-10 space-y-8 overflow-y-auto">
        
        {{-- Section: Analytics --}}
        <div x-show="activeSection === 'analytics'" x-transition class="space-y-6">
            <div class="flex justify-between items-center pb-4 border-b border-white/5">
                <div>
                    <h2 class="text-xl sm:text-2xl font-display font-black tracking-tight">ANALYTICS & REVENUE TERMINAL</h2>
                    <p class="text-xs text-text-secondary">Track platform KPIs, deposits, withdrawals, and Gross Gaming Revenue (GGR).</p>
                </div>
                <span class="px-3 py-1 rounded bg-[#00FF88]/10 border border-[#00FF88]/20 text-[#00FF88] text-[9px] font-mono tracking-widest uppercase">REAL-TIME TELEMETRY</span>
            </div>

            {{-- Stat Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="p-5 rounded-2xl bg-secondary/40 border border-white/5 space-y-2">
                    <p class="text-[9px] text-text-secondary uppercase">Gross Gaming Revenue (GGR)</p>
                    <p class="text-2xl font-display font-black text-accent">₦142,480,000</p>
                    <span class="text-[9px] text-[#00FF88] font-bold">+18.2% vs yesterday</span>
                </div>
                <div class="p-5 rounded-2xl bg-secondary/40 border border-white/5 space-y-2">
                    <p class="text-[9px] text-text-secondary uppercase">Total Stakes Volume</p>
                    <p class="text-2xl font-display font-black text-white">₦380,120,000</p>
                    <span class="text-[9px] text-text-secondary">42,850 wagers placed</span>
                </div>
                <div class="p-5 rounded-2xl bg-secondary/40 border border-white/5 space-y-2">
                    <p class="text-[9px] text-text-secondary uppercase">Total Payouts Paid</p>
                    <p class="text-2xl font-display font-black text-[#FFD700]">₦237,640,000</p>
                    <span class="text-[9px] text-text-secondary">Avg odd payout: 2.45x</span>
                </div>
                <div class="p-5 rounded-2xl bg-secondary/40 border border-white/5 space-y-2">
                    <p class="text-[9px] text-text-secondary uppercase">Active Operators Now</p>
                    <p class="text-2xl font-display font-black text-white">18,450</p>
                    <span class="text-[9px] text-accent font-bold">1,240 new signups</span>
                </div>
            </div>

            {{-- Stakes Chart --}}
            <div class="p-6 rounded-2xl bg-secondary/30 border border-white/5">
                <p class="text-xs font-bold text-white uppercase mb-4">Wagers Volume & Payouts Timeline (Hourly)</p>
                <div class="h-64 relative">
                    <canvas id="stakeChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Section: Risk Management --}}
        <div x-show="activeSection === 'risk'" x-transition class="space-y-6">
            <div class="flex justify-between items-center pb-4 border-b border-white/5">
                <div>
                    <h2 class="text-xl sm:text-2xl font-display font-black tracking-tight">REAL-TIME RISK AUDIT SYSTEM</h2>
                    <p class="text-xs text-text-secondary">Monitor high-value stakes, duplicate IP registrations, and unverified profiles.</p>
                </div>
            </div>

            <div class="glass-premium rounded-[24px] overflow-hidden">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-secondary/60 border-b border-white/5 text-[10px] text-text-secondary font-bold uppercase tracking-wider">
                            <th class="p-4">Operator</th>
                            <th class="p-4">Amount</th>
                            <th class="p-4">Event</th>
                            <th class="p-4">Risk Flag</th>
                            <th class="p-4">Timestamp</th>
                            <th class="p-4">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <template x-for="item in suspiciousStakes">
                            <tr class="hover:bg-white/[0.02]">
                                <td class="p-4 font-bold text-white" x-text="item.user"></td>
                                <td class="p-4 font-mono font-black text-accent" x-text="item.amount"></td>
                                <td class="p-4 text-text-secondary" x-text="item.match"></td>
                                <td class="p-4">
                                    <span class="px-2 py-0.5 rounded text-[8px] font-black border bg-danger/10 border-danger/25 text-danger" x-text="item.type"></span>
                                </td>
                                <td class="p-4 text-text-secondary" x-text="item.time"></td>
                                <td class="p-4">
                                    <span :class="item.status === 'FLAGGED' ? 'text-danger' : (item.status === 'PENDING' ? 'text-gold-highlight' : 'text-accent')" class="font-black tracking-widest text-[9px]" x-text="item.status"></span>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Section: Fraud Detection --}}
        <div x-show="activeSection === 'fraud'" x-transition class="space-y-6">
            <div class="flex justify-between items-center pb-4 border-b border-white/5">
                <div>
                    <h2 class="text-xl sm:text-2xl font-display font-black tracking-tight">FRAUD & INTRUSION ALERTS</h2>
                    <p class="text-xs text-text-secondary">Automated security alerts generated by SEGYRIC Shield AI.</p>
                </div>
            </div>

            <div class="space-y-3">
                <template x-for="alert in fraudAlerts">
                    <div class="p-4 rounded-xl bg-danger/5 border border-danger/20 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <span class="w-8 h-8 rounded-lg bg-danger/10 border border-danger/20 flex items-center justify-center text-danger">
                                <i class="fas fa-exclamation-triangle"></i>
                            </span>
                            <div>
                                <p class="text-xs font-bold text-white" x-text="alert.msg"></p>
                                <p class="text-[9px] text-text-secondary mt-0.5" x-text="'Alert ID: ' + alert.id + ' | Level: ' + alert.level"></p>
                            </div>
                        </div>
                        <span class="text-[10px] text-text-secondary" x-text="alert.time"></span>
                    </div>
                </template>
            </div>
        </div>

        {{-- Section: Bonus Management --}}
        <div x-show="activeSection === 'bonus'" x-transition class="space-y-6">
            <div class="flex justify-between items-center pb-4 border-b border-white/5">
                <div>
                    <h2 class="text-xl sm:text-2xl font-display font-black tracking-tight">CAMPAIGNS & BONUS SYSTEM</h2>
                    <p class="text-xs text-text-secondary">Configure allocations, manage promotions, and track active bonuses.</p>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-5 text-center">
                <div class="p-5 rounded-2xl bg-secondary/40 border border-white/5">
                    <p class="text-[9px] text-text-secondary uppercase">Bonus Pool Budget</p>
                    <p class="text-2xl font-display font-black text-white" x-text="bonusPool.allocated"></p>
                </div>
                <div class="p-5 rounded-2xl bg-secondary/40 border border-white/5">
                    <p class="text-[9px] text-text-secondary uppercase">Claimed Bonuses</p>
                    <p class="text-2xl font-display font-black text-accent" x-text="bonusPool.claimed"></p>
                </div>
                <div class="p-5 rounded-2xl bg-secondary/40 border border-[#00FF88]/10">
                    <p class="text-[9px] text-text-secondary uppercase">Remaining Budget</p>
                    <p class="text-2xl font-display font-black text-gold-highlight" x-text="bonusPool.remaining"></p>
                </div>
            </div>
        </div>

    </main>

</div>

@endsection
