<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SEGYRICBET — The Future of Sports Betting')</title>
    <meta name="description" content="@yield('meta_description', 'SEGYRICBET — The world\'s most advanced AI-powered sports betting platform. Premium design, intelligent predictions, and instant payouts.')">
    <meta name="theme-color" content="#050816">

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // Core palette
                        'deep-space': '#050816',
                        'cosmic-navy': '#0F172A',
                        'surface': '#1E293B',
                        'surface-light': '#334155',

                        // Brand accents
                        accent: '#00FF88',
                        'accent-dark': '#00cc6a',
                        'cyber-blue': '#00E5FF',
                        'electric-purple': '#8B5CF6',
                        'premium-red': '#FF3366',
                        'gold': '#FFD700',
                        'gold-dark': '#B8860B',

                        // Semantic
                        success: '#00FF88',
                        danger: '#FF3366',
                        warning: '#FFD700',
                        info: '#00E5FF',

                        // Legacy compat
                        primary: '#050816',
                        secondary: '#0F172A',
                        'premium-surface': '#1E293B',
                        'neon-blue': '#00E5FF',
                        'neon-purple': '#8B5CF6',
                        'gold-highlight': '#FFD700',
                        'live-indicator': '#FF3366',
                        'text-primary': '#FFFFFF',
                        'text-secondary': '#94A3B8',
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    animation: {
                        'float': 'float 8s ease-in-out infinite',
                        'float-slow': 'float 12s ease-in-out infinite',
                        'float-gentle': 'floatGentle 6s ease-in-out infinite',
                        'glow-pulse': 'glowPulse 3s ease-in-out infinite',
                        'pulse-neon': 'pulseNeon 2s ease-in-out infinite',
                        'slide-up': 'slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1)',
                        'slide-down': 'slideDown 0.4s cubic-bezier(0.16, 1, 0.3, 1)',
                        'fade-in': 'fadeIn 0.5s ease-out',
                        'fade-in-up': 'fadeInUp 0.7s cubic-bezier(0.16, 1, 0.3, 1)',
                        'bounce-subtle': 'bounceSubtle 2.5s ease-in-out infinite',
                        'shimmer': 'shimmer 2.5s linear infinite',
                        'gradient-shift': 'gradientShift 8s ease infinite',
                        'counter': 'counter 0.6s cubic-bezier(0.16, 1, 0.3, 1)',
                        'scale-in': 'scaleIn 0.3s cubic-bezier(0.16, 1, 0.3, 1)',
                        'spin-slow': 'spin 4s linear infinite',
                        'marquee': 'marquee 35s linear infinite',
                        'marquee-slow': 'marquee 60s linear infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        floatGentle: {
                            '0%, 100%': { transform: 'translateY(0) rotate(0deg)' },
                            '33%': { transform: 'translateY(-8px) rotate(1deg)' },
                            '66%': { transform: 'translateY(4px) rotate(-1deg)' },
                        },
                        glowPulse: {
                            '0%, 100%': { opacity: '0.4', transform: 'scale(1)' },
                            '50%': { opacity: '0.8', transform: 'scale(1.05)' },
                        },
                        pulseNeon: {
                            '0%, 100%': { opacity: '1' },
                            '50%': { opacity: '0.3' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(30px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        slideDown: {
                            '0%': { transform: 'translateY(-15px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(24px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        bounceSubtle: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-5px)' },
                        },
                        shimmer: {
                            '0%': { backgroundPosition: '-200% 0' },
                            '100%': { backgroundPosition: '200% 0' },
                        },
                        gradientShift: {
                            '0%, 100%': { backgroundPosition: '0% 50%' },
                            '50%': { backgroundPosition: '100% 50%' },
                        },
                        scaleIn: {
                            '0%': { transform: 'scale(0.9)', opacity: '0' },
                            '100%': { transform: 'scale(1)', opacity: '1' },
                        },
                        marquee: {
                            '0%': { transform: 'translateX(0)' },
                            '100%': { transform: 'translateX(-50%)' },
                        },
                    },
                    backdropBlur: {
                        xs: '2px',
                    },
                    borderRadius: {
                        '4xl': '2rem',
                    },
                },
            },
        }
    </script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Alpine.js --}}
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('betslip', {
                selections: [],
                stake: 1000,
                currency: '₦',
                add(match, selection, odd) {
                    const existing = this.selections.find(x => x.match === match);
                    if (existing) {
                        if (existing.selection === selection) {
                            this.remove(match);
                            return;
                        }
                        this.selections = this.selections.filter(x => x.match !== match);
                    }
                    this.selections.push({ match, selection, odd: parseFloat(odd) });
                },
                remove(match) {
                    this.selections = this.selections.filter(x => x.match !== match);
                },
                clear() {
                    this.selections = [];
                },
                totalOdds() {
                    let total = 1;
                    if (this.selections.length === 0) return 0;
                    this.selections.forEach(s => total *= s.odd);
                    return total.toFixed(2);
                },
                returns() {
                    return (this.stake * this.totalOdds()).toFixed(2);
                }
            });

            // Theme Store — Dark/Light/System Mode
            Alpine.store('theme', {
                mode: localStorage.getItem('segyric_theme') || 'dark',
                init() {
                    this.apply();
                    // Listen for OS theme changes when mode is 'system'
                    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                        if (this.mode === 'system') this.apply();
                    });
                },
                setMode(mode) {
                    this.mode = mode;
                    localStorage.setItem('segyric_theme', mode);
                    this.apply();
                },
                toggle() {
                    this.setMode(this.mode === 'dark' ? 'light' : 'dark');
                },
                apply() {
                    let effective = this.mode;
                    if (this.mode === 'system') {
                        effective = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                    }
                    if (effective === 'light') {
                        document.documentElement.classList.add('light-mode');
                    } else {
                        document.documentElement.classList.remove('light-mode');
                    }
                },
                isDark() {
                    if (this.mode === 'system') {
                        return window.matchMedia('(prefers-color-scheme: dark)').matches;
                    }
                    return this.mode === 'dark';
                }
            });
        });
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* ============================================================
           SEGYRICBET — Award-Winning Design System
           Luxury Futurism | Glassmorphism | Soft Neon | Smart Depth
           ============================================================ */

        /* === BASE === */
        [x-cloak] { display: none !important; }
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        html {
            scroll-behavior: smooth;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #050816;
            color: #E2E8F0;
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* === SCROLLBAR === */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.15);
            border-radius: 99px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 255, 136, 0.4);
        }

        /* === GLASSMORPHISM SYSTEM === */
        .glass-ultra {
            background: linear-gradient(135deg,
                rgba(15, 23, 42, 0.7) 0%,
                rgba(30, 41, 59, 0.4) 50%,
                rgba(15, 23, 42, 0.6) 100%);
            backdrop-filter: blur(40px) saturate(1.8);
            -webkit-backdrop-filter: blur(40px) saturate(1.8);
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow:
                0 8px 32px rgba(0, 0, 0, 0.4),
                0 0 0 1px rgba(255, 255, 255, 0.02),
                inset 0 1px 0 rgba(255, 255, 255, 0.04);
        }
        .glass-ultra:hover {
            border-color: rgba(0, 255, 136, 0.15);
            box-shadow:
                0 16px 48px rgba(0, 0, 0, 0.5),
                0 0 30px rgba(0, 255, 136, 0.03),
                inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }

        .glass-premium {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.65) 0%, rgba(30, 41, 59, 0.45) 100%);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.4), inset 0 1px 0 0 rgba(255, 255, 255, 0.05);
        }
        .glass-premium:hover {
            border-color: rgba(0, 255, 136, 0.15);
            box-shadow: 0 12px 40px 0 rgba(0, 0, 0, 0.5), 0 0 20px 0 rgba(0, 255, 136, 0.04);
        }

        .glass-subtle {
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.04);
        }

        /* === SURFACE CARDS (Interactive) === */
        .surface-card {
            background: linear-gradient(145deg, #0F172A, #1E293B);
            border: 1px solid rgba(255, 255, 255, 0.04);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .surface-card:hover {
            border-color: rgba(0, 255, 136, 0.2);
            transform: translateY(-4px);
            box-shadow:
                0 20px 40px rgba(0, 0, 0, 0.4),
                0 0 20px rgba(0, 255, 136, 0.06);
        }

        /* === NEON GLOW SYSTEM === */
        .neon-text {
            text-shadow: 0 0 7px rgba(0, 255, 136, 0.6), 0 0 20px rgba(0, 255, 136, 0.2);
        }
        .neon-text-blue {
            text-shadow: 0 0 7px rgba(0, 229, 255, 0.6), 0 0 20px rgba(0, 229, 255, 0.2);
        }
        .neon-text-purple {
            text-shadow: 0 0 7px rgba(139, 92, 246, 0.6), 0 0 20px rgba(139, 92, 246, 0.2);
        }
        .neon-text-gold {
            text-shadow: 0 0 7px rgba(255, 215, 0, 0.6), 0 0 20px rgba(255, 215, 0, 0.2);
        }

        .neon-glow {
            box-shadow: 0 0 15px rgba(0, 255, 136, 0.2), 0 0 40px rgba(0, 255, 136, 0.06);
        }
        .neon-glow-blue {
            box-shadow: 0 0 15px rgba(0, 229, 255, 0.2), 0 0 40px rgba(0, 229, 255, 0.06);
        }
        .neon-glow-purple {
            box-shadow: 0 0 15px rgba(139, 92, 246, 0.2), 0 0 40px rgba(139, 92, 246, 0.06);
        }
        .neon-glow-gold {
            box-shadow: 0 0 15px rgba(255, 215, 0, 0.2), 0 0 40px rgba(255, 215, 0, 0.06);
        }

        /* === GRADIENT TEXT === */
        .gradient-text {
            background: linear-gradient(135deg, #00FF88, #00E5FF);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .gradient-text-gold {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .gradient-text-purple {
            background: linear-gradient(135deg, #8B5CF6, #EC4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* === ANIMATED GRADIENT BORDER === */
        .gradient-border {
            position: relative;
        }
        .gradient-border::before {
            content: '';
            position: absolute;
            inset: -1px;
            border-radius: inherit;
            background: linear-gradient(135deg, #00FF88, #00E5FF, #8B5CF6, #FF3366, #00FF88);
            background-size: 400% 400%;
            animation: gradientShift 6s ease infinite;
            z-index: -1;
            opacity: 0.35;
        }

        /* === ODDS BUTTONS === */
        .odds-btn {
            background: rgba(0, 255, 136, 0.05);
            border: 1px solid rgba(0, 255, 136, 0.12);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            cursor: pointer;
            color: #E2E8F0;
        }
        .odds-btn:hover {
            background: rgba(0, 255, 136, 0.12);
            border-color: rgba(0, 255, 136, 0.5);
            box-shadow: 0 0 15px rgba(0, 255, 136, 0.15);
            transform: translateY(-1px);
        }
        .odds-btn.active {
            background: #00FF88;
            color: #050816;
            border-color: #00FF88;
            font-weight: 800;
            box-shadow: 0 0 20px rgba(0, 255, 136, 0.3);
        }

        /* Odds change flash */
        @keyframes odds-up-glow {
            0% { background-color: rgba(0, 255, 136, 0.25); box-shadow: 0 0 15px rgba(0, 255, 136, 0.5); }
            100% { background-color: rgba(0, 255, 136, 0.05); box-shadow: none; }
        }
        @keyframes odds-down-glow {
            0% { background-color: rgba(255, 51, 102, 0.25); box-shadow: 0 0 15px rgba(255, 51, 102, 0.5); }
            100% { background-color: rgba(0, 255, 136, 0.05); box-shadow: none; }
        }
        .animate-odds-up { animation: odds-up-glow 1.5s cubic-bezier(0.25, 1, 0.5, 1) forwards; }
        .animate-odds-down { animation: odds-down-glow 1.5s cubic-bezier(0.25, 1, 0.5, 1) forwards; }

        /* === BETTING CARD === */
        .bet-card {
            background: linear-gradient(145deg, #0F172A, #1E293B);
            border: 1px solid rgba(255, 255, 255, 0.04);
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .bet-card:hover {
            border-color: rgba(0, 255, 136, 0.2);
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.4), 0 0 20px rgba(0, 255, 136, 0.04);
        }

        /* === BUTTON SYSTEM === */
        .btn-primary {
            background: linear-gradient(135deg, #00FF88, #00d997);
            color: #050816;
            font-weight: 800;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
        }
        .btn-primary::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 40%, rgba(255,255,255,0.2) 50%, transparent 60%);
            background-size: 200% 100%;
            animation: shimmer 3s linear infinite;
            opacity: 0;
            transition: opacity 0.3s;
        }
        .btn-primary:hover {
            box-shadow: 0 0 30px rgba(0, 255, 136, 0.35), 0 8px 24px rgba(0, 0, 0, 0.4);
            transform: translateY(-2px);
        }
        .btn-primary:hover::before { opacity: 1; }
        .btn-primary:active { transform: translateY(0) scale(0.98); }

        .btn-ghost {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: #E2E8F0;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .btn-ghost:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.15);
            transform: translateY(-1px);
        }

        /* === INPUT SYSTEM === */
        .input-dark {
            background: rgba(5, 8, 22, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.06);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            color: #E2E8F0;
        }
        .input-dark:focus {
            border-color: #00FF88;
            box-shadow: 0 0 0 3px rgba(0, 255, 136, 0.08), 0 0 20px rgba(0, 255, 136, 0.1);
            outline: none;
        }

        /* === BACKGROUND GRID === */
        .bg-grid {
            background-image:
                linear-gradient(rgba(0, 229, 255, 0.012) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 229, 255, 0.012) 1px, transparent 1px);
            background-size: 48px 48px;
        }

        /* === LIVE PULSE DOT === */
        .live-dot {
            width: 8px;
            height: 8px;
            background: #FF3366;
            border-radius: 50%;
            display: inline-block;
            animation: pulseNeon 1.5s ease-in-out infinite;
            box-shadow: 0 0 10px rgba(255, 51, 102, 0.6);
        }

        /* === UTILITIES === */
        .transition-smooth { transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1); }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* === SECTION REVEAL ANIMATION === */
        .reveal-section {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal-section.revealed {
            opacity: 1;
            transform: translateY(0);
        }

        /* === ANIMATED MESH GRADIENT === */
        .mesh-gradient {
            background:
                radial-gradient(ellipse at 20% 50%, rgba(0, 255, 136, 0.06) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 20%, rgba(0, 229, 255, 0.05) 0%, transparent 50%),
                radial-gradient(ellipse at 40% 80%, rgba(139, 92, 246, 0.04) 0%, transparent 50%);
        }

        /* === BADGE SYSTEM === */
        .badge-accent {
            background: rgba(0, 255, 136, 0.1);
            border: 1px solid rgba(0, 255, 136, 0.2);
            color: #00FF88;
        }
        .badge-gold {
            background: rgba(255, 215, 0, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.2);
            color: #FFD700;
        }
        .badge-purple {
            background: rgba(139, 92, 246, 0.1);
            border: 1px solid rgba(139, 92, 246, 0.2);
            color: #8B5CF6;
        }
        .badge-red {
            background: rgba(255, 51, 102, 0.1);
            border: 1px solid rgba(255, 51, 102, 0.2);
            color: #FF3366;
        }
        .badge-blue {
            background: rgba(0, 229, 255, 0.1);
            border: 1px solid rgba(0, 229, 255, 0.2);
            color: #00E5FF;
        }

        /* === SPORT CARD 3D PERSPECTIVE === */
        .sport-card-3d {
            perspective: 800px;
            transform-style: preserve-3d;
        }
        .sport-card-3d:hover {
            transform: rotateY(-3deg) rotateX(2deg) translateY(-6px);
        }

        /* === COUNTER ANIMATION === */
        @keyframes countUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .count-animate { animation: countUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        /* === SELECTION / HIGHLIGHT === */
        ::selection {
            background: rgba(0, 255, 136, 0.25);
            color: #fff;
        }

        /* ============================================================
           LIGHT MODE OVERRIDES
           Premium light palette with subtle shadows
           ============================================================ */
        .light-mode body,
        .light-mode .bg-deep-space {
            background: #F8FAFC !important;
            color: #1E293B !important;
        }
        .light-mode .bg-grid {
            background-image:
                linear-gradient(rgba(15, 23, 42, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(15, 23, 42, 0.03) 1px, transparent 1px) !important;
        }
        /* Text colors */
        .light-mode .text-white { color: #0F172A !important; }
        .light-mode .text-text-secondary { color: #64748B !important; }
        .light-mode .text-text-secondary\/60,
        .light-mode .text-text-secondary\/50,
        .light-mode .text-text-secondary\/40 { color: #94A3B8 !important; }

        /* Surfaces */
        .light-mode .glass-ultra,
        .light-mode .glass-premium {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(40px) saturate(1.5) !important;
            border-color: rgba(15, 23, 42, 0.08) !important;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06), 0 0 0 1px rgba(0, 0, 0, 0.03) !important;
        }
        .light-mode .glass-subtle {
            background: rgba(255, 255, 255, 0.6) !important;
            backdrop-filter: blur(12px) !important;
            border-color: rgba(15, 23, 42, 0.06) !important;
        }
        .light-mode .surface-card,
        .light-mode .bet-card {
            background: linear-gradient(145deg, #FFFFFF, #F1F5F9) !important;
            border-color: rgba(15, 23, 42, 0.06) !important;
        }
        .light-mode .surface-card:hover,
        .light-mode .bet-card:hover {
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.08), 0 0 0 1px rgba(0, 255, 136, 0.15) !important;
        }

        /* Cosmic navy surfaces */
        .light-mode .bg-cosmic-navy\/30,
        .light-mode .bg-cosmic-navy\/40,
        .light-mode .bg-cosmic-navy\/50 {
            background: rgba(241, 245, 249, 0.7) !important;
        }

        /* Borders */
        .light-mode [class*="border-white\/"] {
            border-color: rgba(15, 23, 42, 0.08) !important;
        }

        /* Input */
        .light-mode .input-dark {
            background: rgba(241, 245, 249, 0.8) !important;
            border-color: rgba(15, 23, 42, 0.1) !important;
            color: #0F172A !important;
        }
        .light-mode .input-dark:focus {
            border-color: #00cc6a !important;
            box-shadow: 0 0 0 3px rgba(0, 204, 106, 0.1) !important;
        }

        /* Odds buttons */
        .light-mode .odds-btn {
            background: rgba(0, 204, 106, 0.04) !important;
            border-color: rgba(0, 204, 106, 0.15) !important;
            color: #0F172A !important;
        }
        .light-mode .odds-btn:hover {
            background: rgba(0, 204, 106, 0.1) !important;
        }
        .light-mode .odds-btn .text-accent {
            color: #00994D !important;
        }

        /* Header & Footer */
        .light-mode header,
        .light-mode .bg-deep-space\/95,
        .light-mode .bg-deep-space\/80 {
            background: rgba(255, 255, 255, 0.92) !important;
        }
        .light-mode footer {
            background: #F1F5F9 !important;
        }

        /* Scrollbar */
        .light-mode ::-webkit-scrollbar-thumb {
            background: rgba(15, 23, 42, 0.12) !important;
        }
        .light-mode ::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 204, 106, 0.4) !important;
        }

        /* Accent stays green but slightly darker for readability */
        .light-mode .text-accent { color: #00994D !important; }
        .light-mode .gradient-text {
            background: linear-gradient(135deg, #00994D, #0097A7) !important;
            -webkit-background-clip: text !important;
            -webkit-text-fill-color: transparent !important;
        }

        /* Badge adjustments for contrast */
        .light-mode .badge-accent {
            background: rgba(0, 153, 77, 0.08) !important;
            border-color: rgba(0, 153, 77, 0.2) !important;
            color: #00994D !important;
        }

        /* Ambient orbs hidden in light mode */
        .light-mode .fixed.inset-0.overflow-hidden.pointer-events-none { opacity: 0 !important; }

        /* Neon glows → subtle shadows in light mode */
        .light-mode .neon-glow,
        .light-mode .neon-glow-blue,
        .light-mode .neon-glow-purple,
        .light-mode .neon-glow-gold {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06) !important;
        }
        .light-mode .neon-text,
        .light-mode .neon-text-blue,
        .light-mode .neon-text-purple,
        .light-mode .neon-text-gold {
            text-shadow: none !important;
        }

        /* Selection in light mode */
        .light-mode ::selection {
            background: rgba(0, 153, 77, 0.2);
            color: #0F172A;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-deep-space min-h-screen bg-grid">
    <script>
    window.addEventListener('error', function(e) {
        let errDiv = document.getElementById('debug-error-box');
        if (!errDiv) {
            errDiv = document.createElement('div');
            errDiv.id = 'debug-error-box';
            errDiv.style.cssText = 'position: fixed; top: 0; left: 0; right: 0; background: #FF3366; color: white; padding: 10px; z-index: 99999; font-size: 11px; font-family: monospace; word-break: break-all;';
            document.body.appendChild(errDiv);
        }
        errDiv.innerHTML += '<p>' + e.message + ' at ' + e.filename + ':' + e.lineno + '</p>';
    });
    </script>

    {{-- Ambient Lighting Orbs --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-48 -right-48 w-[500px] h-[500px] bg-accent/[0.03] rounded-full blur-[120px] animate-float"></div>
        <div class="absolute top-1/3 -left-48 w-[600px] h-[600px] bg-cyber-blue/[0.025] rounded-full blur-[140px] animate-float-slow" style="animation-delay: 3s;"></div>
        <div class="absolute -bottom-48 right-1/4 w-[450px] h-[450px] bg-electric-purple/[0.025] rounded-full blur-[130px] animate-float" style="animation-delay: 5s;"></div>
        <div class="absolute top-2/3 left-1/3 w-[350px] h-[350px] bg-premium-red/[0.015] rounded-full blur-[100px] animate-float-slow" style="animation-delay: 7s;"></div>
    </div>

    {{-- Page Wrapper --}}
    <div class="relative z-10 flex flex-col min-h-screen overflow-x-hidden">

        {{-- Header --}}
        @if (!request()->routeIs('login', 'signup'))
            @include('layouts.header')
        @endif

        {{-- Mobile Quick Navigation Bar + Right Drawer --}}
        @if (!request()->routeIs('login', 'signup', 'wallet.*'))
            @include('layouts.mobile-quick-nav')
        @endif

        {{-- Main Content --}}
        <main class="flex-1">
            @yield('content')
        </main>

        {{-- Footer --}}
        @if (!request()->routeIs('login', 'signup'))
            @include('layouts.footer')
        @endif

    </div>

    {{-- Mobile Menu Overlay --}}
    <div id="mobileMenuOverlay" class="fixed inset-0 bg-black/70 backdrop-blur-sm z-40 hidden transition-opacity duration-300"></div>

    {{-- Global Scripts --}}
    <script>
        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            const overlay = document.getElementById('mobileMenuOverlay');
            menu?.classList.toggle('-translate-x-full');
            overlay?.classList.toggle('hidden');
        }

        // Close mobile menu on overlay click
        document.getElementById('mobileMenuOverlay')?.addEventListener('click', toggleMobileMenu);

        // Profile Dropdown
        function toggleProfileDropdown() {
            const dropdown = document.getElementById('profileDropdown');
            dropdown?.classList.toggle('hidden');
        }

        // Close dropdown on outside click
        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('profileDropdown');
            const trigger = document.getElementById('profileTrigger');
            if (dropdown && trigger && !trigger.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth' });
            });
        });

        // Section Reveal Observer
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -60px 0px' });

        document.querySelectorAll('.reveal-section').forEach(el => {
            revealObserver.observe(el);
        });

        // Legacy compat
        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            el.style.opacity = '0';
            revealObserver.observe(el);
        });
    </script>

    {{-- Mobile Bottom Navigation --}}
    @if (!request()->routeIs('login', 'signup', 'wallet.deposit'))
        @include('layouts.mobile-nav')
    @endif

    @stack('scripts')
</body>
</html>
