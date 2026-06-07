{{-- ============================================================ --}}
{{-- SEGYRIC BET — Premium Sticky Header / Navbar                --}}
{{-- ============================================================ --}}

<header class="fixed top-0 left-0 right-0 z-50 glass-strong" id="mainHeader">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-18">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-2 group flex-shrink-0">
                <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-accent to-neon-blue flex items-center justify-center shadow-lg shadow-accent/20 group-hover:shadow-accent/40 transition-smooth">
                    <i class="fas fa-bolt text-primary text-sm font-bold"></i>
                </div>
                <span class="text-xl font-display font-bold tracking-tight hidden sm:block">
                    <span class="text-white group-hover:text-accent transition-colors duration-300">SEGYRIC</span>
                    <span class="text-accent neon-text"> BET</span>
                </span>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden lg:flex items-center gap-1">
                <a href="{{ url('/') }}" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth relative group">
                    <i class="fas fa-home mr-1.5 text-xs"></i> Home
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-0.5 bg-accent rounded-full group-hover:w-3/4 transition-all duration-300"></span>
                </a>
                <a href="#live" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth relative group">
                    <span class="live-dot mr-1.5"></span> Live Matches
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-0.5 bg-accent rounded-full group-hover:w-3/4 transition-all duration-300"></span>
                </a>
                <a href="#sports" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth relative group">
                    <i class="fas fa-futbol mr-1.5 text-xs"></i> Sports
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-0.5 bg-accent rounded-full group-hover:w-3/4 transition-all duration-300"></span>
                </a>
                <a href="#casino" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth relative group">
                    <i class="fas fa-dice mr-1.5 text-xs"></i> Casino
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-0.5 bg-accent rounded-full group-hover:w-3/4 transition-all duration-300"></span>
                </a>
                <a href="#promos" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth relative group">
                    <i class="fas fa-gift mr-1.5 text-xs"></i> Promotions
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-0.5 bg-accent rounded-full group-hover:w-3/4 transition-all duration-300"></span>
                </a>
                <a href="{{ url('/dashboard') }}" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth relative group">
                    <i class="fas fa-chart-line mr-1.5 text-xs"></i> Dashboard
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-0.5 bg-accent rounded-full group-hover:w-3/4 transition-all duration-300"></span>
                </a>
            </nav>

            {{-- Right Section --}}
            <div class="flex items-center gap-2 sm:gap-3">

                {{-- Wallet Balance (visible when logged in) --}}
                <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-accent/5 border border-accent/20 hover:border-accent/40 transition-smooth cursor-pointer group">
                    <i class="fas fa-wallet text-accent text-xs"></i>
                    <span class="text-sm font-semibold text-white group-hover:text-accent transition-colors">₦0.00</span>
                    <i class="fas fa-plus-circle text-accent/60 text-xs group-hover:text-accent transition-colors"></i>
                </div>

                {{-- Notification Bell --}}
                <button class="relative p-2 rounded-lg text-gray-400 hover:text-accent hover:bg-accent/5 transition-smooth hidden sm:block" id="notificationBtn">
                    <i class="fas fa-bell text-sm"></i>
                    <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                </button>

                {{-- Auth Buttons --}}
                <div class="flex items-center gap-2">
                    <a href="{{ url('/login') }}" class="px-4 py-2 rounded-xl text-sm font-semibold text-gray-300 hover:text-white border border-white/10 hover:border-accent/40 hover:bg-accent/5 transition-smooth hidden sm:block">
                        Log In
                    </a>
                    <a href="{{ url('/signup') }}" class="px-4 py-2 rounded-xl text-sm font-bold btn-primary">
                        Sign Up
                    </a>
                </div>

                {{-- Profile Dropdown (visible when logged in) --}}
                <div class="relative hidden" id="profileSection">
                    <button onclick="toggleProfileDropdown()" id="profileTrigger" class="flex items-center gap-2 p-1.5 rounded-xl hover:bg-white/5 transition-smooth">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-accent to-neon-blue flex items-center justify-center">
                            <span class="text-xs font-bold text-primary">SB</span>
                        </div>
                        <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                    </button>
                    {{-- Dropdown Menu --}}
                    <div id="profileDropdown" class="hidden absolute right-0 top-full mt-2 w-56 rounded-2xl glass border border-white/10 shadow-2xl shadow-black/50 py-2 animate-slide-down">
                        <div class="px-4 py-3 border-b border-white/5">
                            <p class="text-sm font-semibold text-white">Segyric User</p>
                            <p class="text-xs text-gray-400">user@segyricbet.com</p>
                        </div>
                        <a href="{{ url('/dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth">
                            <i class="fas fa-chart-pie text-xs w-4"></i> Dashboard
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth">
                            <i class="fas fa-wallet text-xs w-4"></i> Wallet
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth">
                            <i class="fas fa-cog text-xs w-4"></i> Settings
                        </a>
                        <div class="border-t border-white/5 mt-1 pt-1">
                            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-red-400 hover:text-red-300 hover:bg-red-500/5 transition-smooth">
                                <i class="fas fa-sign-out-alt text-xs w-4"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Mobile Menu Button --}}
                <button onclick="toggleMobileMenu()" class="lg:hidden p-2 rounded-lg text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth" id="mobileMenuBtn">
                    <i class="fas fa-bars text-lg"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- Accent Line --}}
    <div class="h-[1px] bg-gradient-to-r from-transparent via-accent/30 to-transparent"></div>
</header>

{{-- Mobile Slide-Out Menu --}}
<div id="mobileMenu" class="fixed top-0 left-0 w-72 h-full z-50 glass-strong transform -translate-x-full transition-transform duration-300 ease-in-out lg:hidden">
    <div class="flex flex-col h-full">
        {{-- Mobile Menu Header --}}
        <div class="flex items-center justify-between p-4 border-b border-white/5">
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-accent to-neon-blue flex items-center justify-center">
                    <i class="fas fa-bolt text-primary text-xs"></i>
                </div>
                <span class="text-lg font-display font-bold">
                    <span class="text-white">SEGYRIC</span>
                    <span class="text-accent"> BET</span>
                </span>
            </a>
            <button onclick="toggleMobileMenu()" class="p-2 rounded-lg text-gray-400 hover:text-white transition-smooth">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>

        {{-- Wallet Card --}}
        <div class="mx-4 mt-4 p-3 rounded-xl bg-gradient-to-r from-accent/10 to-neon-blue/10 border border-accent/20">
            <p class="text-xs text-gray-400 mb-1">Wallet Balance</p>
            <p class="text-xl font-bold text-white">₦0.00</p>
            <div class="flex gap-2 mt-2">
                <button class="flex-1 py-1.5 rounded-lg bg-accent/20 text-accent text-xs font-semibold hover:bg-accent/30 transition-smooth">Deposit</button>
                <button class="flex-1 py-1.5 rounded-lg bg-white/5 text-gray-300 text-xs font-semibold hover:bg-white/10 transition-smooth">Withdraw</button>
            </div>
        </div>

        {{-- Mobile Nav Links --}}
        <nav class="flex-1 overflow-y-auto py-4 px-2">
            <a href="{{ url('/') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth">
                <i class="fas fa-home w-5 text-center"></i> Home
            </a>
            <a href="#live" onclick="toggleMobileMenu()" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth">
                <span class="live-dot ml-1 mr-0.5"></span> Live Matches
            </a>
            <a href="#sports" onclick="toggleMobileMenu()" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth">
                <i class="fas fa-futbol w-5 text-center"></i> Sports
            </a>
            <a href="#casino" onclick="toggleMobileMenu()" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth">
                <i class="fas fa-dice w-5 text-center"></i> Casino
            </a>
            <a href="#promos" onclick="toggleMobileMenu()" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth">
                <i class="fas fa-gift w-5 text-center"></i> Promotions
            </a>
            <a href="{{ url('/dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth">
                <i class="fas fa-chart-line w-5 text-center"></i> Dashboard
            </a>

            <div class="border-t border-white/5 my-3 mx-4"></div>

            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth">
                <i class="fas fa-ticket-alt w-5 text-center"></i> My Bets
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth">
                <i class="fas fa-history w-5 text-center"></i> Transactions
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:text-accent hover:bg-accent/5 transition-smooth">
                <i class="fas fa-cog w-5 text-center"></i> Settings
            </a>
        </nav>

        {{-- Mobile Auth Buttons --}}
        <div class="p-4 border-t border-white/5 space-y-2">
            <a href="{{ url('/login') }}" class="block w-full py-2.5 rounded-xl text-center text-sm font-semibold text-gray-300 border border-white/10 hover:border-accent/40 transition-smooth">
                Log In
            </a>
            <a href="{{ url('/signup') }}" class="block w-full py-2.5 rounded-xl text-center text-sm font-bold btn-primary">
                Sign Up Free
            </a>
        </div>
    </div>
</div>

{{-- Spacer for fixed header --}}
<div class="h-16 lg:h-18"></div>
