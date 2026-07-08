<div
    x-show="profileOpen"
    x-transition:enter="transition ease-out duration-250"
    x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
    x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
    class="absolute right-0 mt-3 w-80 rounded-2xl py-3 z-50 origin-top-right overflow-hidden shadow-2xl"
    style="background: #ffffff; border: 1px solid #f1f5f9; border-top: 2.5px solid #00FF88;"
    x-cloak
>
    {{-- User summary header --}}
    <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
        @if($headerUser->avatar)
            <img src="{{ $headerUser->avatar }}" alt="{{ $headerUser->username }}" class="w-10 h-10 rounded-xl border-2 border-accent object-cover shadow-md">
        @else
            <div class="w-10 h-10 rounded-xl bg-accent/10 border border-accent/20 flex items-center justify-center shadow-sm">
                <span class="font-display font-black text-[#00b06b] text-sm">{{ strtoupper(substr($headerUser->username, 0, 2)) }}</span>
            </div>
        @endif
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2">
                <p class="font-black text-slate-800 truncate text-xs leading-none">{{ $headerUser->username }}</p>
                <span class="badge-gold-light px-1 py-0.5 rounded text-[6px] font-black uppercase tracking-wider leading-none">VIP</span>
            </div>
            <div class="mt-1 flex items-center gap-1.5 text-[8.5px] text-slate-500 font-semibold">
                <span>UID #{{ str_pad($headerUser->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
        </div>
    </div>

    {{-- Financial Panel --}}
    <div class="px-5 py-3 border-b border-slate-100 bg-slate-50">
        <div class="flex items-center justify-between">
            <span class="text-[9px] text-slate-500 uppercase tracking-widest font-black">Total Balance</span>
            <span class="text-sm font-mono font-black text-slate-800">
                {{ $headerSymbol }}<span x-show="showBalance" x-text="Number(headerBalance).toLocaleString(undefined, {minimumFractionDigits: 2})"></span><span x-show="!showBalance" x-cloak>******</span>
            </span>
        </div>
        <div class="grid grid-cols-2 gap-2.5 mt-3">
            <a href="{{ route('wallet.deposit') }}" class="py-2.5 rounded-xl bg-gradient-to-r from-accent to-[#00d997] text-deep-space font-black uppercase text-center text-[10px] tracking-wider active:scale-[0.97] transition-all shadow-md hover:brightness-105">
                Deposit
            </a>
            <a href="{{ route('wallet.withdraw') }}" class="py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-black uppercase text-center text-[10px] tracking-wider active:scale-[0.97] border border-slate-200/60 transition-all">
                Withdraw
            </a>
        </div>
    </div>

    {{-- Grid of Menu Options --}}
    <div class="grid grid-cols-2 gap-1.5 px-4 py-3.5 border-b border-slate-100 bg-white">
        <a href="{{ url('/dashboard') }}" class="group flex flex-col justify-between p-3 rounded-xl border border-slate-100 bg-slate-50/50 hover:bg-slate-50 hover:border-accent/20 transition-all duration-250">
            <div class="flex items-center gap-2">
                <i class="fas fa-user-cog text-[#00b06b] text-xs group-hover:scale-110 transition-transform w-4 text-center"></i>
                <span class="text-[10px] font-black text-slate-700 group-hover:text-[#00b06b] transition-colors">My Profile</span>
            </div>
            <span class="text-[7.5px] text-slate-400 font-medium mt-1.5">Settings & KYC</span>
        </a>

        <a href="{{ url('/dashboard') }}" class="group flex flex-col justify-between p-3 rounded-xl border border-slate-100 bg-slate-50/50 hover:bg-slate-50 hover:border-accent/20 transition-all duration-250">
            <div class="flex items-center gap-2">
                <i class="fas fa-receipt text-[#00b06b] text-xs group-hover:scale-110 transition-transform w-4 text-center"></i>
                <span class="text-[10px] font-black text-slate-700 group-hover:text-[#00b06b] transition-colors">Bet History</span>
            </div>
            <span class="text-[7.5px] text-slate-400 font-medium mt-1.5">Open & Settled</span>
        </a>

        <a href="{{ url('/dashboard') }}" class="group flex flex-col justify-between p-3 rounded-xl border border-slate-100 bg-slate-50/50 hover:bg-slate-50 hover:border-accent/20 transition-all duration-250">
            <div class="flex items-center gap-2">
                <i class="fas fa-exchange-alt text-cyber-blue text-xs group-hover:scale-110 transition-transform w-4 text-center"></i>
                <span class="text-[10px] font-black text-slate-700 group-hover:text-cyber-blue transition-colors">Transactions</span>
            </div>
            <span class="text-[7.5px] text-slate-400 font-medium mt-1.5">Deposits & Logs</span>
        </a>

        <a href="{{ url('/dashboard') }}" class="group flex flex-col justify-between p-3 rounded-xl border border-slate-100 bg-slate-50/50 hover:bg-slate-50 hover:border-accent/20 transition-all duration-250">
            <div class="flex items-center gap-2">
                <i class="fas fa-crown text-gold text-xs group-hover:scale-110 transition-transform w-4 text-center"></i>
                <span class="text-[10px] font-black text-slate-700 group-hover:text-gold transition-colors">VIP Club</span>
            </div>
            <span class="text-[7.5px] text-slate-400 font-medium mt-1.5">Loyalty Perks</span>
        </a>

        <a href="{{ url('/dashboard') }}" class="group flex flex-col justify-between p-3 rounded-xl border border-slate-100 bg-slate-50/50 hover:bg-slate-50 hover:border-accent/20 transition-all duration-250">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fas fa-gift text-electric-purple text-xs group-hover:scale-110 transition-transform w-4 text-center"></i>
                    <span class="text-[10px] font-black text-slate-700 group-hover:text-electric-purple transition-colors">Gifts</span>
                </div>
                <span class="px-1 py-0.5 rounded bg-electric-purple/10 text-electric-purple text-[7px] font-bold uppercase leading-none font-black">New</span>
            </div>
            <span class="text-[7.5px] text-slate-400 font-medium mt-1.5">Claim Rewards</span>
        </a>

        <a href="{{ url('/dashboard') }}" class="group flex flex-col justify-between p-3 rounded-xl border border-slate-100 bg-slate-50/50 hover:bg-slate-50 hover:border-accent/20 transition-all duration-250">
            <div class="flex items-center gap-2">
                <i class="fas fa-shield-alt text-[#00b06b] text-xs group-hover:scale-110 transition-transform w-4 text-center"></i>
                <span class="text-[10px] font-black text-slate-700 group-hover:text-[#00b06b] transition-colors">Security</span>
            </div>
            <span class="text-[7.5px] text-slate-400 font-medium mt-1.5">Password & 2FA</span>
        </a>
    </div>

    {{-- Logout --}}
    <div class="px-5 pt-3 pb-1">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 py-3 rounded-xl text-[10px] font-black uppercase tracking-wider text-red-600 bg-red-50 border border-red-100 hover:bg-red-100 hover:border-red-200 active:scale-[0.98] transition-all cursor-pointer">
                <i class="fas fa-sign-out-alt text-xs"></i>
                <span>Sign Out Account</span>
            </button>
        </form>
    </div>
</div>
