{{-- ============================================================ --}}
{{-- SEGYRICBET — Premium Footer                                  --}}
{{-- ============================================================ --}}

<footer class="hidden lg:block relative bg-deep-space border-t border-white/[0.04] pt-20 pb-8 overflow-hidden">
    {{-- Ambient lighting --}}
    <div class="absolute bottom-0 right-0 w-[600px] h-[600px] bg-accent/[0.03] rounded-full blur-[160px] pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-cyber-blue/[0.025] rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        {{-- Top: Newsletter CTA --}}
        <div class="glass-ultra rounded-3xl p-8 sm:p-10 mb-16 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div>
                <h3 class="text-xl font-display font-black text-white">Stay Ahead of the Game</h3>
                <p class="text-sm text-text-secondary mt-1">Get AI predictions, exclusive promotions, and insider tips delivered weekly.</p>
            </div>
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <input type="email" placeholder="Enter your email" class="input-dark px-4 py-3 rounded-xl text-sm w-full sm:w-64">
                <button class="btn-primary px-6 py-3 rounded-xl text-sm font-bold whitespace-nowrap">Subscribe</button>
            </div>
        </div>

        {{-- Main Grid --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-8 mb-16">
            
            {{-- Brand Column --}}
            <div class="col-span-2">
                <a href="{{ url('/') }}" class="flex items-center gap-3 mb-5 group">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-accent via-cyber-blue to-electric-purple flex items-center justify-center shadow-lg shadow-accent/20 group-hover:shadow-accent/40 transition-all duration-500">
                        <span class="text-deep-space font-display font-black text-lg">S</span>
                    </div>
                    <span class="text-lg font-display font-black tracking-wide text-white">
                        SEGYRIC<span class="text-accent">BET</span>
                    </span>
                </a>
                <p class="text-sm text-text-secondary leading-relaxed max-w-sm mb-6">
                    The world's most advanced AI-powered sportsbook. Premium design meets intelligent betting technology.
                </p>
                <div class="flex items-center gap-2.5">
                    @foreach(['twitter' => 'fa-x-twitter', 'telegram' => 'fa-telegram-plane', 'instagram' => 'fa-instagram', 'discord' => 'fa-discord', 'youtube' => 'fa-youtube'] as $name => $icon)
                        <a href="#" class="w-9 h-9 rounded-xl bg-white/[0.03] border border-white/[0.06] flex items-center justify-center text-text-secondary hover:text-accent hover:border-accent/25 hover:bg-accent/5 transition-all duration-300" aria-label="{{ $name }}">
                            <i class="fab {{ $icon }} text-sm"></i>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Sportsbook --}}
            <div>
                <h4 class="text-xs font-display font-bold tracking-wider text-white uppercase mb-5">Sportsbook</h4>
                <ul class="space-y-3 text-sm text-text-secondary">
                    <li><a href="{{ url('/dashboard') }}" class="hover:text-accent transition-colors duration-200 flex items-center gap-2"><i class="w-1 h-1 rounded-full bg-accent/40"></i> Live Betting</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors duration-200 flex items-center gap-2"><i class="w-1 h-1 rounded-full bg-accent/40"></i> Football</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors duration-200 flex items-center gap-2"><i class="w-1 h-1 rounded-full bg-accent/40"></i> eSports</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors duration-200 flex items-center gap-2"><i class="w-1 h-1 rounded-full bg-accent/40"></i> Virtual Sports</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors duration-200 flex items-center gap-2"><i class="w-1 h-1 rounded-full bg-accent/40"></i> Casino</a></li>
                </ul>
            </div>

            {{-- Platform --}}
            <div>
                <h4 class="text-xs font-display font-bold tracking-wider text-white uppercase mb-5">Platform</h4>
                <ul class="space-y-3 text-sm text-text-secondary">
                    <li><a href="#" class="hover:text-accent transition-colors duration-200 flex items-center gap-2"><i class="w-1 h-1 rounded-full bg-cyber-blue/40"></i> AI Predictions</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors duration-200 flex items-center gap-2"><i class="w-1 h-1 rounded-full bg-cyber-blue/40"></i> Leaderboards</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors duration-200 flex items-center gap-2"><i class="w-1 h-1 rounded-full bg-cyber-blue/40"></i> VIP Rewards</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors duration-200 flex items-center gap-2"><i class="w-1 h-1 rounded-full bg-cyber-blue/40"></i> Affiliate</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors duration-200 flex items-center gap-2"><i class="w-1 h-1 rounded-full bg-cyber-blue/40"></i> Cashback</a></li>
                </ul>
            </div>

            {{-- Support --}}
            <div>
                <h4 class="text-xs font-display font-bold tracking-wider text-white uppercase mb-5">Support</h4>
                <ul class="space-y-3 text-sm text-text-secondary">
                    <li><a href="#" class="hover:text-accent transition-colors duration-200 flex items-center gap-2"><i class="w-1 h-1 rounded-full bg-electric-purple/40"></i> 24/7 Live Chat</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors duration-200 flex items-center gap-2"><i class="w-1 h-1 rounded-full bg-electric-purple/40"></i> Help Center</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors duration-200 flex items-center gap-2"><i class="w-1 h-1 rounded-full bg-electric-purple/40"></i> Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors duration-200 flex items-center gap-2"><i class="w-1 h-1 rounded-full bg-electric-purple/40"></i> Terms of Service</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors duration-200 flex items-center gap-2"><i class="w-1 h-1 rounded-full bg-electric-purple/40"></i> Responsible Gaming</a></li>
                </ul>
            </div>

            {{-- Download App --}}
            <div>
                <h4 class="text-xs font-display font-bold tracking-wider text-white uppercase mb-5">Get the App</h4>
                <div class="space-y-3">
                    <a href="#" class="flex items-center gap-3 p-3 rounded-xl bg-white/[0.03] border border-white/[0.06] hover:border-accent/20 transition-all duration-300 group">
                        <i class="fab fa-apple text-xl text-white"></i>
                        <div>
                            <p class="text-[8px] text-text-secondary uppercase tracking-wider">Download on</p>
                            <p class="text-xs font-bold text-white group-hover:text-accent transition-colors">App Store</p>
                        </div>
                    </a>
                    <a href="#" class="flex items-center gap-3 p-3 rounded-xl bg-white/[0.03] border border-white/[0.06] hover:border-accent/20 transition-all duration-300 group">
                        <i class="fab fa-google-play text-xl text-white"></i>
                        <div>
                            <p class="text-[8px] text-text-secondary uppercase tracking-wider">Get it on</p>
                            <p class="text-xs font-bold text-white group-hover:text-accent transition-colors">Google Play</p>
                        </div>
                    </a>
                </div>
            </div>

        </div>

        {{-- Payment & Security --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 py-8 border-y border-white/[0.04] items-center mb-8">
            <div>
                <span class="text-[9px] uppercase font-bold text-text-secondary tracking-[0.15em] block mb-3">SECURE PAYMENT METHODS</span>
                <div class="flex flex-wrap items-center gap-2">
                    @php
                        $payments = [
                            ['icon' => 'fab fa-cc-visa', 'name' => 'Visa', 'color' => 'text-cyber-blue'],
                            ['icon' => 'fab fa-cc-mastercard', 'name' => 'Mastercard', 'color' => 'text-gold'],
                            ['icon' => 'fab fa-bitcoin', 'name' => 'Bitcoin', 'color' => 'text-gold'],
                            ['icon' => 'fab fa-ethereum', 'name' => 'Ethereum', 'color' => 'text-electric-purple'],
                            ['icon' => 'fab fa-apple-pay', 'name' => 'Apple Pay', 'color' => 'text-white'],
                            ['icon' => 'fab fa-google-pay', 'name' => 'Google Pay', 'color' => 'text-accent'],
                        ];
                    @endphp
                    @foreach($payments as $pay)
                        <div class="px-3 py-2 rounded-xl bg-white/[0.02] border border-white/[0.06] text-text-secondary hover:text-white transition-colors text-xs flex items-center gap-1.5">
                            <i class="{{ $pay['icon'] }} text-sm {{ $pay['color'] }}"></i>
                            <span>{{ $pay['name'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="md:text-right">
                <span class="text-[9px] uppercase font-bold text-text-secondary tracking-[0.15em] block mb-3">SECURITY & LICENSING</span>
                <div class="flex flex-wrap md:justify-end items-center gap-2">
                    <span class="badge-accent px-3 py-1.5 rounded-xl text-[9px] font-mono tracking-widest uppercase">SSL 256-BIT</span>
                    <span class="badge-gold px-3 py-1.5 rounded-xl text-[9px] font-mono tracking-widest uppercase">LICENSED</span>
                    <span class="badge-red px-3 py-1.5 rounded-xl text-[9px] font-mono tracking-widest uppercase">18+ ONLY</span>
                </div>
            </div>
        </div>

        {{-- Bottom --}}
        <div class="space-y-5">
            {{-- Responsible Gaming --}}
            <div class="p-5 rounded-2xl bg-premium-red/[0.04] border border-premium-red/10 text-[11px] text-premium-red/80 leading-relaxed text-center font-medium">
                <i class="fas fa-exclamation-triangle mr-1.5 text-premium-red"></i>
                <strong>RESPONSIBLE GAMING:</strong> Betting involves risk and can be addictive. Gamble responsibly. Only wager what you can afford to lose. If you need help, visit our Responsible Gaming portal or contact support.
            </div>

            {{-- Copyright --}}
            <p class="text-[10px] text-text-secondary/50 leading-relaxed text-center">
                &copy; {{ date('Y') }} SEGYRICBET. All rights reserved. Operated by Segyric Global Entertainment Ltd. Licensed under SG-482-901-{{ date('Y') }} by the National Lottery Regulatory Commission (NLRC). All gambling activities subject to local laws.
            </p>
        </div>

    </div>
</footer>
