<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Wallet — Segyric')</title>
    <meta name="description" content="@yield('meta_description', 'Manage your Segyric wallet — deposits, withdrawals, and payment methods.')">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest"></script>

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        /* ─── Wallet Design Tokens ─────────────────────────── */
        :root {
            --ink: #E2E8F0;
            --ink-muted: #94A3B8;
            --paper: #050816;
            --mist: #0F172A;
            --fog: #1E293B;
            --fog-light: #334155;
            --brand: #00FF88;
            --brand-dim: rgba(0, 255, 136, 0.12);
            --brand-subtle: rgba(0, 255, 136, 0.06);
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
            --info: #3B82F6;

            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 20px;
            --radius-full: 999px;

            --ease-out-quint: cubic-bezier(0.22, 1, 0.36, 1);
            --duration-fast: 180ms;
            --duration-normal: 280ms;
        }

        /* ─── Wallet Card (Glassmorphism) ─────────────────── */
        .wallet-card {
            background: linear-gradient(135deg, rgba(0, 255, 136, 0.08) 0%, rgba(15, 23, 42, 0.8) 40%, rgba(30, 41, 59, 0.6) 100%);
            backdrop-filter: blur(40px) saturate(1.6);
            -webkit-backdrop-filter: blur(40px) saturate(1.6);
            border: 1px solid rgba(0, 255, 136, 0.12);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.05);
            border-radius: var(--radius-lg);
            transition: all var(--duration-fast) var(--ease-out-quint);
        }
        .wallet-card:hover {
            border-color: rgba(0, 255, 136, 0.25);
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.5), 0 0 40px rgba(0, 255, 136, 0.04);
        }

        /* ─── Amount Input ────────────────────────────────── */
        .amount-input {
            font-family: 'JetBrains Mono', monospace;
            font-size: 2.5rem;
            font-weight: 700;
            background: transparent;
            border: none;
            color: var(--ink);
            text-align: center;
            outline: none;
            width: 100%;
            caret-color: var(--brand);
        }
        .amount-input::placeholder {
            color: var(--fog-light);
        }
        .amount-input-container {
            background: var(--mist);
            border: 2px solid transparent;
            border-radius: var(--radius-md);
            padding: 1.5rem;
            transition: border-color var(--duration-fast) var(--ease-out-quint);
        }
        .amount-input-container:focus-within {
            border-color: var(--brand);
            box-shadow: 0 0 0 4px rgba(0, 255, 136, 0.08);
        }

        /* ─── Method Card ─────────────────────────────────── */
        .method-card {
            background: var(--mist);
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: var(--radius-md);
            padding: 1rem 1.25rem;
            cursor: pointer;
            transition: all var(--duration-fast) var(--ease-out-quint);
            min-height: 44px;
        }
        .method-card:hover {
            background: rgba(15, 23, 42, 0.9);
            border-color: rgba(0, 255, 136, 0.15);
            transform: translateY(-2px);
        }
        .method-card.selected {
            background: var(--brand-dim);
            border-color: var(--brand);
            box-shadow: 0 0 20px rgba(0, 255, 136, 0.08);
        }
        .method-card.disabled {
            opacity: 0.4;
            cursor: not-allowed;
            pointer-events: none;
        }

        /* ─── Quick Amount Chips ──────────────────────────── */
        .chip {
            background: var(--mist);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: var(--radius-full);
            padding: 0.5rem 1.25rem;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--ink-muted);
            cursor: pointer;
            transition: all var(--duration-fast) var(--ease-out-quint);
            white-space: nowrap;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
        }
        .chip:hover {
            background: var(--brand-subtle);
            border-color: rgba(0, 255, 136, 0.2);
            color: var(--brand);
        }
        .chip.active {
            background: var(--brand);
            border-color: var(--brand);
            color: var(--paper);
        }

        /* ─── Status Pills ────────────────────────────────── */
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.25rem 0.75rem;
            border-radius: var(--radius-full);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .status-pill .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }
        .status-pill.succeeded { background: rgba(16, 185, 129, 0.12); color: #10B981; }
        .status-pill.succeeded .dot { background: #10B981; }
        .status-pill.failed { background: rgba(239, 68, 68, 0.12); color: #EF4444; }
        .status-pill.failed .dot { background: #EF4444; }
        .status-pill.processing, .status-pill.pending { background: rgba(245, 158, 11, 0.12); color: #F59E0B; }
        .status-pill.processing .dot, .status-pill.pending .dot { background: #F59E0B; animation: pulse 2s infinite; }
        .status-pill.expired { background: rgba(100, 116, 139, 0.12); color: #64748B; }
        .status-pill.expired .dot { background: #64748B; }
        .status-pill.requires_action { background: rgba(0, 255, 136, 0.12); color: #00FF88; }
        .status-pill.requires_action .dot { background: #00FF88; animation: pulse 1.5s infinite; }

        /* ─── Transaction Row ─────────────────────────────── */
        .tx-row {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.25rem;
            border-radius: var(--radius-md);
            transition: background var(--duration-fast) var(--ease-out-quint);
            cursor: pointer;
        }
        .tx-row:hover {
            background: rgba(15, 23, 42, 0.6);
        }

        /* ─── Skeleton Loading ────────────────────────────── */
        .skeleton {
            background: linear-gradient(90deg, var(--fog) 25%, rgba(51, 65, 85, 0.6) 50%, var(--fog) 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
            border-radius: var(--radius-sm);
        }

        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        /* ─── Count-up Animation ──────────────────────────── */
        @keyframes countUp {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .count-animate {
            animation: countUp 0.6s var(--ease-out-quint) forwards;
        }

        /* ─── Success Checkmark ───────────────────────────── */
        @keyframes drawCheck {
            0% { stroke-dashoffset: 100; }
            100% { stroke-dashoffset: 0; }
        }
        .check-draw {
            stroke-dasharray: 100;
            stroke-dashoffset: 100;
            animation: drawCheck 0.4s var(--ease-out-quint) 0.2s forwards;
        }

        /* ─── Bottom CTA (Mobile) ─────────────────────────── */
        @media (max-width: 640px) {
            .bottom-cta {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                padding: 1rem 1.5rem calc(1rem + env(safe-area-inset-bottom));
                background: linear-gradient(to top, var(--paper) 80%, transparent);
                z-index: 40;
            }
        }

        /* ─── Focus Visible ───────────────────────────────── */
        :focus-visible {
            outline: 2px solid var(--brand);
            outline-offset: 2px;
        }

        /* ─── Page Transition ─────────────────────────────── */
        .page-enter {
            animation: fadeInUp 0.4s var(--ease-out-quint) forwards;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="min-h-screen font-sans antialiased" style="background: var(--paper); color: var(--ink);">

    {{-- Subtle grid background --}}
    <div class="fixed inset-0 pointer-events-none opacity-30" style="
        background-image:
            linear-gradient(rgba(0, 255, 136, 0.008) 1px, transparent 1px),
            linear-gradient(90deg, rgba(0, 255, 136, 0.008) 1px, transparent 1px);
        background-size: 48px 48px;
    "></div>

    {{-- Navigation --}}
    <nav class="sticky top-0 z-50 backdrop-blur-xl border-b" style="background: rgba(5, 8, 22, 0.85); border-color: rgba(255, 255, 255, 0.04);">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            {{-- Back + Logo --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-sm font-medium hover:text-[var(--brand)] transition-colors" style="color: var(--ink-muted);">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">Dashboard</span>
                </a>
                <div class="w-px h-5 bg-white/10 hidden sm:block"></div>
                <span class="text-lg font-bold font-['Outfit']" style="color: var(--brand);">Wallet</span>
            </div>

            {{-- Wallet Tabs --}}
            <div class="flex items-center gap-1 text-sm">
                @php
                    $currentRoute = request()->route()?->getName() ?? '';
                    $tabs = [
                        ['route' => 'wallet.deposit', 'label' => 'Deposit', 'icon' => 'arrow-down-circle'],
                        ['route' => 'wallet.withdraw', 'label' => 'Withdraw', 'icon' => 'arrow-up-circle'],
                        ['route' => 'wallet.methods', 'label' => 'Methods', 'icon' => 'credit-card'],
                        ['route' => 'wallet.history', 'label' => 'History', 'icon' => 'clock'],
                    ];
                @endphp
                @foreach($tabs as $tab)
                    <a href="{{ route($tab['route']) }}"
                       class="flex items-center gap-1.5 px-3 py-2 rounded-lg font-medium transition-all duration-200 {{ $currentRoute === $tab['route'] ? 'text-[var(--brand)]' : 'hover:text-white' }}"
                       style="{{ $currentRoute === $tab['route'] ? 'background: var(--brand-dim);' : 'color: var(--ink-muted);' }}">
                        <i data-lucide="{{ $tab['icon'] }}" class="w-4 h-4"></i>
                        <span class="hidden md:inline">{{ $tab['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pb-32 sm:pb-8 page-enter">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    {{-- Toast Container --}}
    <div id="toast-container"
         x-data="{ toasts: [] }"
         @toast.window="
            toasts.push({ id: Date.now(), message: $event.detail.message, type: $event.detail.type || 'success' });
            setTimeout(() => toasts.shift(), 4000);
         "
         class="fixed bottom-20 sm:bottom-6 right-4 sm:right-6 z-50 flex flex-col gap-2">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="true"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-1 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-1"
                 x-transition:leave-end="opacity-0"
                 class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium shadow-2xl backdrop-blur-xl"
                 :style="toast.type === 'error'
                    ? 'background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #FCA5A5;'
                    : 'background: rgba(0, 255, 136, 0.1); border: 1px solid rgba(0, 255, 136, 0.2); color: #00FF88;'">
                <template x-if="toast.type === 'success'">
                    <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path class="check-draw" d="M5 12l5 5L19 7"/></svg>
                </template>
                <template x-if="toast.type === 'error'">
                    <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0"></i>
                </template>
                <span x-text="toast.message"></span>
            </div>
        </template>
    </div>

    @livewireScripts
    <script>lucide.createIcons();</script>
    <script>
        // Re-initialize lucide icons after Livewire updates
        document.addEventListener('livewire:navigated', () => lucide.createIcons());
        if (typeof Livewire !== 'undefined') {
            Livewire.hook('morph.updated', () => {
                setTimeout(() => lucide.createIcons(), 50);
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
