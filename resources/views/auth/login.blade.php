{{-- ============================================================ --}}
{{-- SEGYRIC BET — Login Page                                    --}}
{{-- ============================================================ --}}

@extends('layouts.app')

@section('title', 'Log In — SEGYRIC BET')
@section('meta_description', 'Log in to your SEGYRIC BET account. Access your bets, wallet, and live matches.')

@section('content')

<section class="min-h-[calc(100vh-4rem)] flex items-center justify-center py-12 px-4 relative overflow-hidden">
    {{-- Background Effects --}}
    <div class="absolute inset-0">
        <div class="absolute top-1/3 left-1/4 w-[400px] h-[400px] bg-accent/8 rounded-full blur-[120px] animate-float"></div>
        <div class="absolute bottom-1/4 right-1/3 w-[350px] h-[350px] bg-neon-blue/6 rounded-full blur-[100px] animate-float" style="animation-delay: 3s;"></div>
    </div>

    <div class="relative w-full max-w-md animate-fade-in">
        {{-- Glow behind card --}}
        <div class="absolute -inset-1 bg-gradient-to-r from-accent/20 via-neon-blue/10 to-accent/20 rounded-3xl blur-xl opacity-50"></div>

        {{-- Login Card --}}
        <div class="relative glass rounded-3xl p-8 sm:p-10 neon-border">
            {{-- Header --}}
            <div class="text-center mb-8">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 mb-6 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-accent to-neon-blue flex items-center justify-center shadow-lg shadow-accent/20">
                        <i class="fas fa-bolt text-primary font-bold"></i>
                    </div>
                    <span class="text-xl font-display font-bold">
                        <span class="text-white">SEGYRIC</span>
                        <span class="text-accent"> BET</span>
                    </span>
                </a>
                <h1 class="text-2xl font-display font-bold text-white mb-2">Welcome Back</h1>
                <p class="text-sm text-gray-400">Log in to continue your winning streak</p>
            </div>

            {{-- Login Form --}}
            <form method="POST" action="#" class="space-y-5">
                @csrf

                {{-- Email Input --}}
                <div>
                    <label for="email" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fas fa-envelope text-gray-500 text-sm"></i>
                        </div>
                        <input type="email" id="email" name="email" required
                            class="w-full pl-11 pr-4 py-3.5 rounded-xl input-dark text-sm text-white placeholder-gray-500 font-medium"
                            placeholder="you@example.com">
                    </div>
                    {{-- Validation error placeholder --}}
                    @error('email')
                        <p class="text-xs text-red-400 mt-1.5 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle text-[10px]"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Password Input --}}
                <div>
                    <label for="password" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fas fa-lock text-gray-500 text-sm"></i>
                        </div>
                        <input type="password" id="password" name="password" required
                            class="w-full pl-11 pr-12 py-3.5 rounded-xl input-dark text-sm text-white placeholder-gray-500 font-medium"
                            placeholder="••••••••">
                        <button type="button" onclick="togglePassword('password', this)" class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-500 hover:text-accent transition-colors">
                            <i class="fas fa-eye text-sm"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-red-400 mt-1.5 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle text-[10px]"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Remember Me & Forgot Password --}}
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <div class="relative">
                            <input type="checkbox" name="remember" class="sr-only peer">
                            <div class="w-5 h-5 rounded-md bg-white/5 border border-white/10 peer-checked:bg-accent peer-checked:border-accent transition-smooth flex items-center justify-center">
                                <i class="fas fa-check text-[8px] text-primary opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                            </div>
                        </div>
                        <span class="text-xs text-gray-400 group-hover:text-gray-300 transition-colors">Remember me</span>
                    </label>
                    <a href="#" class="text-xs text-accent hover:text-accent-dark font-medium transition-colors">
                        Forgot password?
                    </a>
                </div>

                {{-- Login Button --}}
                <button type="submit" class="w-full py-3.5 rounded-xl btn-primary text-sm font-bold flex items-center justify-center gap-2 group">
                    Log In
                    <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform duration-200"></i>
                </button>
            </form>

            {{-- Divider --}}
            <div class="flex items-center gap-4 my-6">
                <div class="flex-1 h-px bg-white/5"></div>
                <span class="text-xs text-gray-500 font-medium">Or continue with</span>
                <div class="flex-1 h-px bg-white/5"></div>
            </div>

            {{-- Social Login --}}
            <div class="grid grid-cols-3 gap-3">
                <button class="flex items-center justify-center gap-2 py-3 rounded-xl bg-white/5 border border-white/5 text-gray-400 hover:text-white hover:bg-white/10 hover:border-white/10 transition-smooth group">
                    <i class="fab fa-google text-sm group-hover:text-red-400 transition-colors"></i>
                </button>
                <button class="flex items-center justify-center gap-2 py-3 rounded-xl bg-white/5 border border-white/5 text-gray-400 hover:text-white hover:bg-white/10 hover:border-white/10 transition-smooth group">
                    <i class="fab fa-apple text-sm group-hover:text-white transition-colors"></i>
                </button>
                <button class="flex items-center justify-center gap-2 py-3 rounded-xl bg-white/5 border border-white/5 text-gray-400 hover:text-white hover:bg-white/10 hover:border-white/10 transition-smooth group">
                    <i class="fab fa-facebook-f text-sm group-hover:text-blue-400 transition-colors"></i>
                </button>
            </div>

            {{-- Sign Up Link --}}
            <p class="text-center text-sm text-gray-400 mt-8">
                Don't have an account?
                <a href="{{ url('/signup') }}" class="text-accent font-semibold hover:underline transition-colors">
                    Sign Up Free
                </a>
            </p>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>
@endpush
