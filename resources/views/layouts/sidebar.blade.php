{{-- ============================================================ --}}
{{-- SEGYRIC BET — Dashboard Sidebar                             --}}
{{-- ============================================================ --}}

{{-- Desktop Sidebar --}}
<aside class="hidden lg:flex flex-col w-64 min-h-[calc(100vh-4rem)] glass-strong border-r border-white/5 flex-shrink-0" id="desktopSidebar">

    {{-- User Profile Card --}}
    <div class="p-5 border-b border-white/5">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-accent to-neon-blue flex items-center justify-center shadow-lg shadow-accent/20">
                <span class="text-sm font-bold text-primary">SU</span>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-white truncate">Segyric User</p>
                <p class="text-xs text-gray-400 truncate">VIP Level 3 <i class="fas fa-crown text-yellow-500 text-[10px] ml-0.5"></i></p>
            </div>
            <span class="w-2.5 h-2.5 rounded-full bg-accent shadow-sm shadow-accent/50"></span>
        </div>

        {{-- Wallet Quick View --}}
        <div class="p-3 rounded-xl bg-gradient-to-r from-accent/10 to-neon-blue/5 border border-accent/10">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[10px] uppercase tracking-wider text-gray-400 font-medium">Balance</span>
                <i class="fas fa-eye text-[10px] text-gray-500 cursor-pointer hover:text-accent transition-colors"></i>
            </div>
            <p class="text-lg font-bold text-white">₦125,430<span class="text-sm text-gray-400">.50</span></p>
            <div class="flex gap-2 mt-2.5">
                <button class="flex-1 py-1.5 rounded-lg btn-primary text-xs">
                    <i class="fas fa-plus mr-1"></i> Deposit
                </button>
                <button class="flex-1 py-1.5 rounded-lg bg-white/5 text-gray-300 text-xs font-semibold border border-white/5 hover:border-accent/30 hover:text-accent transition-smooth">
                    <i class="fas fa-arrow-up mr-1"></i> Withdraw
                </button>
            </div>
        </div>
    </div>

    {{-- Navigation Menu --}}
    <nav class="flex-1 overflow-y-auto py-3 px-3 space-y-0.5">

        <p class="text-[10px] uppercase tracking-widest text-gray-500 font-semibold px-3 pt-2 pb-2">Main Menu</p>

        <a href="{{ url('/dashboard') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-smooth
            {{ request()->is('dashboard') ? 'bg-accent/10 text-accent border border-accent/20 shadow-sm shadow-accent/5' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
            <div class="w-8 h-8 rounded-lg {{ request()->is('dashboard') ? 'bg-accent/20' : 'bg-white/5' }} flex items-center justify-center transition-smooth">
                <i class="fas fa-chart-pie text-xs {{ request()->is('dashboard') ? 'text-accent' : 'text-gray-500' }}"></i>
            </div>
            Dashboard
            {{ request()->is('dashboard') ? '' : '' }}
        </a>

        <a href="#" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-smooth">
            <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center">
                <i class="fas fa-ticket-alt text-xs text-gray-500"></i>
            </div>
            My Bets
            <span class="ml-auto text-[10px] px-2 py-0.5 rounded-full bg-accent/10 text-accent font-semibold">12</span>
        </a>

        <a href="#" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-smooth">
            <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center">
                <i class="fas fa-broadcast-tower text-xs text-gray-500"></i>
            </div>
            Live Matches
            <span class="ml-auto"><span class="live-dot"></span></span>
        </a>

        <a href="#" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-smooth">
            <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center">
                <i class="fas fa-wallet text-xs text-gray-500"></i>
            </div>
            Wallet
        </a>

        <p class="text-[10px] uppercase tracking-widest text-gray-500 font-semibold px-3 pt-4 pb-2">Finance</p>

        <a href="#" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-smooth">
            <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center">
                <i class="fas fa-arrow-circle-down text-xs text-green-500"></i>
            </div>
            Deposit
        </a>

        <a href="#" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-smooth">
            <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center">
                <i class="fas fa-arrow-circle-up text-xs text-blue-400"></i>
            </div>
            Withdraw
        </a>

        <a href="#" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-smooth">
            <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center">
                <i class="fas fa-exchange-alt text-xs text-gray-500"></i>
            </div>
            Transactions
        </a>

        <p class="text-[10px] uppercase tracking-widest text-gray-500 font-semibold px-3 pt-4 pb-2">Other</p>

        <a href="#" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-smooth">
            <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center">
                <i class="fas fa-gift text-xs text-yellow-500"></i>
            </div>
            Promotions
            <span class="ml-auto text-[10px] px-2 py-0.5 rounded-full bg-yellow-500/10 text-yellow-500 font-semibold">New</span>
        </a>

        <a href="#" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-smooth">
            <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center">
                <i class="fas fa-cog text-xs text-gray-500"></i>
            </div>
            Settings
        </a>
    </nav>

    {{-- Logout --}}
    <div class="p-3 border-t border-white/5">
        <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-red-400/70 hover:text-red-400 hover:bg-red-500/5 transition-smooth">
            <div class="w-8 h-8 rounded-lg bg-red-500/5 flex items-center justify-center">
                <i class="fas fa-sign-out-alt text-xs text-red-500/50"></i>
            </div>
            Logout
        </a>
    </div>
</aside>

{{-- Mobile Sidebar Toggle Button (floating) --}}
<button onclick="toggleDashboardSidebar()" class="lg:hidden fixed bottom-20 left-4 z-40 w-12 h-12 rounded-xl btn-primary shadow-xl shadow-accent/30 flex items-center justify-center" id="sidebarToggle">
    <i class="fas fa-bars text-sm"></i>
</button>

{{-- Mobile Sidebar Overlay --}}
<div id="dashSidebarOverlay" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity duration-300" onclick="toggleDashboardSidebar()"></div>

{{-- Mobile Sidebar --}}
<aside id="mobileDashSidebar" class="fixed top-0 left-0 w-72 h-full z-50 glass-strong transform -translate-x-full transition-transform duration-300 ease-in-out lg:hidden overflow-y-auto">

    {{-- Close Button --}}
    <div class="flex items-center justify-between p-4 border-b border-white/5">
        <span class="text-sm font-display font-bold text-white">
            <span class="text-accent">⚡</span> Dashboard
        </span>
        <button onclick="toggleDashboardSidebar()" class="p-2 rounded-lg text-gray-400 hover:text-white transition-smooth">
            <i class="fas fa-times"></i>
        </button>
    </div>

    {{-- User Profile Card --}}
    <div class="p-4 border-b border-white/5">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-accent to-neon-blue flex items-center justify-center">
                <span class="text-sm font-bold text-primary">SU</span>
            </div>
            <div>
                <p class="text-sm font-semibold text-white">Segyric User</p>
                <p class="text-xs text-gray-400">VIP Level 3 <i class="fas fa-crown text-yellow-500 text-[10px]"></i></p>
            </div>
        </div>
        <div class="p-3 rounded-xl bg-accent/5 border border-accent/10">
            <p class="text-[10px] text-gray-400 uppercase tracking-wider">Balance</p>
            <p class="text-lg font-bold text-white">₦125,430.50</p>
        </div>
    </div>

    {{-- Mobile Nav (same items as desktop) --}}
    <nav class="py-3 px-3 space-y-0.5">
        <a href="{{ url('/dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium bg-accent/10 text-accent border border-accent/20">
            <i class="fas fa-chart-pie w-5 text-center text-xs"></i> Dashboard
        </a>
        <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-smooth">
            <i class="fas fa-ticket-alt w-5 text-center text-xs"></i> My Bets
        </a>
        <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-smooth">
            <i class="fas fa-broadcast-tower w-5 text-center text-xs"></i> Live Matches
        </a>
        <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-smooth">
            <i class="fas fa-wallet w-5 text-center text-xs"></i> Wallet
        </a>
        <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-smooth">
            <i class="fas fa-arrow-circle-down w-5 text-center text-xs text-green-500"></i> Deposit
        </a>
        <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-smooth">
            <i class="fas fa-arrow-circle-up w-5 text-center text-xs text-blue-400"></i> Withdraw
        </a>
        <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-smooth">
            <i class="fas fa-exchange-alt w-5 text-center text-xs"></i> Transactions
        </a>
        <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-smooth">
            <i class="fas fa-gift w-5 text-center text-xs text-yellow-500"></i> Promotions
        </a>
        <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-smooth">
            <i class="fas fa-cog w-5 text-center text-xs"></i> Settings
        </a>
        <div class="border-t border-white/5 my-2"></div>
        <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-red-400/70 hover:text-red-400 hover:bg-red-500/5 transition-smooth">
            <i class="fas fa-sign-out-alt w-5 text-center text-xs"></i> Logout
        </a>
    </nav>
</aside>

@push('scripts')
<script>
    function toggleDashboardSidebar() {
        const sidebar = document.getElementById('mobileDashSidebar');
        const overlay = document.getElementById('dashSidebarOverlay');
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
</script>
@endpush
