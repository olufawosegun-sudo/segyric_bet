{{-- ============================================================ --}}
{{-- SEGYRIC BET — Sign Up Page                                  --}}
{{-- ============================================================ --}}

@extends('layouts.app')

@section('title', 'Sign Up — SEGYRIC BET')
@section('meta_description', 'Create your free SEGYRIC BET account. Get a ₦100,000 welcome bonus on your first deposit.')

@section('content')

<section class="min-h-[calc(100vh-4rem)] flex items-center justify-center py-12 px-4 relative overflow-hidden">
    {{-- Background Effects --}}
    <div class="absolute inset-0">
        <div class="absolute top-1/4 right-1/4 w-[400px] h-[400px] bg-neon-purple/8 rounded-full blur-[120px] animate-float"></div>
        <div class="absolute bottom-1/3 left-1/4 w-[350px] h-[350px] bg-accent/6 rounded-full blur-[100px] animate-float" style="animation-delay: 2s;"></div>
    </div>

    <div class="relative w-full max-w-lg animate-fade-in">
        {{-- Glow behind card --}}
        <div class="absolute -inset-1 bg-gradient-to-r from-neon-purple/20 via-accent/10 to-neon-blue/20 rounded-3xl blur-xl opacity-40"></div>

        {{-- Signup Card --}}
        <div class="relative glass-ultra rounded-3xl p-8 sm:p-10 border border-white/[0.08]">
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
                <h1 class="text-2xl font-display font-bold text-white mb-2">Create Your Account</h1>
                <p class="text-sm text-gray-400">Join 50,000+ winners and claim your ₦100K bonus</p>
            </div>

            {{-- Bonus Badge --}}
            <div class="flex items-center gap-3 p-3 rounded-xl bg-accent/5 border border-accent/10 mb-6">
                <div class="w-10 h-10 rounded-xl bg-accent/10 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-gift text-accent"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-accent">Welcome Bonus</p>
                    <p class="text-[10px] text-gray-400">Get <span class="text-white font-semibold">₦100,000</span> free on your first deposit</p>
                </div>
            </div>

            {{-- Registration Form --}}
            <form method="POST" action="{{ route('signup.submit') }}" class="space-y-4">
                @csrf

                {{-- Username --}}
                <div>
                    <label for="username" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fas fa-user text-gray-500 text-sm"></i>
                        </div>
                        <input type="text" id="username" name="username" required value="{{ old('username') }}"
                            class="w-full pl-11 pr-4 py-3.5 rounded-xl input-dark text-sm text-white placeholder-gray-500 font-medium"
                            placeholder="Choose a username">
                    </div>
                    @error('username')
                        <p class="text-xs text-red-400 mt-1.5 flex items-center gap-1"><i class="fas fa-exclamation-circle text-[10px]"></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="signup_email" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fas fa-envelope text-gray-500 text-sm"></i>
                        </div>
                        <input type="email" id="signup_email" name="email" required value="{{ old('email') }}"
                            class="w-full pl-11 pr-4 py-3.5 rounded-xl input-dark text-sm text-white placeholder-gray-500 font-medium"
                            placeholder="you@example.com">
                    </div>
                    @error('email')
                        <p class="text-xs text-red-400 mt-1.5 flex items-center gap-1"><i class="fas fa-exclamation-circle text-[10px]"></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- Country & Currency Row --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Country --}}
                    <div>
                        <label for="country" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Country</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <i class="fas fa-globe text-gray-500 text-sm"></i>
                            </div>
                            <select id="country" name="country" required onchange="updateCountryDetails()"
                                class="w-full pl-11 pr-4 py-3.5 rounded-xl input-dark text-sm text-white placeholder-gray-500 font-medium appearance-none">
                                <option value="" disabled selected>Select Country</option>
                                @foreach($countries as $country => $data)
                                    <option value="{{ $country }}" data-currency="{{ $data['currency'] }}" data-dialcode="{{ $data['code'] }}" {{ old('country') === $country ? 'selected' : '' }}>{{ $country }}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-500 text-xs"></i>
                            </div>
                        </div>
                        @error('country')
                            <p class="text-xs text-red-400 mt-1.5 flex items-center gap-1"><i class="fas fa-exclamation-circle text-[10px]"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Currency --}}
                    <div>
                        <label for="currency" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Currency</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <i class="fas fa-coins text-gray-500 text-sm"></i>
                            </div>
                            <input type="text" id="currency" name="currency" required readonly
                                value="{{ old('currency') }}"
                                class="w-full pl-11 pr-4 py-3.5 rounded-xl input-dark text-sm text-gray-400 font-medium bg-white/5 cursor-not-allowed"
                                placeholder="Auto-generated">
                        </div>
                        @error('currency')
                            <p class="text-xs text-red-400 mt-1.5 flex items-center gap-1"><i class="fas fa-exclamation-circle text-[10px]"></i> {{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Phone Number --}}
                <div>
                    <label for="phone" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">
                        Phone Number <span class="text-gray-500 font-normal lowercase">(optional)</span>
                    </label>
                    <div class="flex">
                        <div class="relative flex items-center border border-white/10 bg-white/5 rounded-l-xl px-4 text-sm font-medium text-white shadow-inner">
                            <span id="dialCodeDisplay">+00</span>
                        </div>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                            class="w-full pl-4 pr-4 py-3.5 rounded-r-xl input-dark text-sm text-white placeholder-gray-500 font-medium border-l-0"
                            placeholder="800 000 0000">
                    </div>
                    @error('phone')
                        <p class="text-xs text-red-400 mt-1.5 flex items-center gap-1"><i class="fas fa-exclamation-circle text-[10px]"></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- Password Row --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Password --}}
                    <div>
                        <label for="signup_password" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <i class="fas fa-lock text-gray-500 text-sm"></i>
                            </div>
                            <input type="password" id="signup_password" name="password" required minlength="8"
                                class="w-full pl-11 pr-11 py-3.5 rounded-xl input-dark text-sm text-white placeholder-gray-500 font-medium"
                                placeholder="Min. 8 characters"
                                oninput="checkPasswordStrength(this.value)">
                            <button type="button" onclick="togglePassword('signup_password', this)" class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-500 hover:text-accent transition-colors">
                                <i class="fas fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Confirm</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <i class="fas fa-lock text-gray-500 text-sm"></i>
                            </div>
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                class="w-full pl-11 pr-11 py-3.5 rounded-xl input-dark text-sm text-white placeholder-gray-500 font-medium"
                                placeholder="Repeat password">
                            <button type="button" onclick="togglePassword('password_confirmation', this)" class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-500 hover:text-accent transition-colors">
                                <i class="fas fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Password Strength Indicator --}}
                <div id="passwordStrength" class="hidden">
                    <div class="flex gap-1.5 mb-1">
                        <div class="h-1 flex-1 rounded-full bg-white/5" id="str1"></div>
                        <div class="h-1 flex-1 rounded-full bg-white/5" id="str2"></div>
                        <div class="h-1 flex-1 rounded-full bg-white/5" id="str3"></div>
                        <div class="h-1 flex-1 rounded-full bg-white/5" id="str4"></div>
                    </div>
                    <p class="text-[10px] text-gray-500" id="strLabel">Password strength</p>
                </div>

                {{-- Terms Checkbox --}}
                <div class="flex items-start gap-3 pt-1">
                    <div class="relative mt-0.5">
                        <input type="checkbox" name="terms" id="terms" required class="sr-only peer">
                        <label for="terms" class="w-5 h-5 rounded-md bg-white/5 border border-white/10 peer-checked:bg-accent peer-checked:border-accent transition-smooth flex items-center justify-center cursor-pointer">
                            <i class="fas fa-check text-[8px] text-primary opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                        </label>
                    </div>
                    <label for="terms" class="text-xs text-gray-400 leading-relaxed cursor-pointer">
                        I agree to the <a href="#" class="text-accent hover:underline">Terms of Service</a>,
                        <a href="#" class="text-accent hover:underline">Privacy Policy</a>, and confirm I am at least 18 years old.
                    </label>
                </div>

                {{-- Signup Button --}}
                <button type="submit" class="w-full py-3.5 rounded-xl btn-primary text-sm font-bold flex items-center justify-center gap-2 group mt-2">
                    <i class="fas fa-rocket text-xs"></i>
                    Create Account & Claim Bonus
                    <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform duration-200"></i>
                </button>
            </form>

            {{-- Divider --}}
            <div class="flex items-center gap-4 my-6">
                <div class="flex-1 h-px bg-white/5"></div>
                <span class="text-xs text-gray-500 font-medium">Or sign up with</span>
                <div class="flex-1 h-px bg-white/5"></div>
            </div>

            {{-- Google Sign Up Button --}}
            <a href="{{ route('google.redirect') }}" class="flex items-center justify-center gap-3 w-full py-3.5 px-4 rounded-xl bg-white/5 border border-white/10 text-white hover:text-white hover:bg-white/10 hover:border-accent/40 transition-smooth group font-semibold text-sm shadow-lg shadow-black/20">
                <div class="w-6 h-6 rounded-lg bg-white/10 flex items-center justify-center group-hover:bg-white/20 transition-colors">
                    <i class="fab fa-google text-red-400 text-sm group-hover:scale-110 transition-transform"></i>
                </div>
                Continue with Google
            </a>

            {{-- Login Redirect --}}
            <p class="text-center text-sm text-gray-400 mt-8">
                Already have an account?
                <a href="{{ url('/login') }}" class="text-accent font-semibold hover:underline transition-colors">
                    Log In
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

    function updateCountryDetails() {
        const countrySelect = document.getElementById('country');
        const selectedOption = countrySelect.options[countrySelect.selectedIndex];
        const currencyInput = document.getElementById('currency');
        const dialCodeDisplay = document.getElementById('dialCodeDisplay');
        
        if (selectedOption && selectedOption.dataset.currency) {
            currencyInput.value = selectedOption.dataset.currency;
            dialCodeDisplay.textContent = selectedOption.dataset.dialcode || '+00';
        } else {
            currencyInput.value = '';
            dialCodeDisplay.textContent = '+00';
        }
    }

    function checkPasswordStrength(password) {
        const container = document.getElementById('passwordStrength');
        const bars = [document.getElementById('str1'), document.getElementById('str2'), document.getElementById('str3'), document.getElementById('str4')];
        const label = document.getElementById('strLabel');

        if (password.length === 0) { container.classList.add('hidden'); return; }
        container.classList.remove('hidden');

        let strength = 0;
        if (password.length >= 8) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;

        const colors = ['bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-accent'];
        const labels = ['Weak', 'Fair', 'Good', 'Strong'];

        bars.forEach((bar, i) => {
            bar.className = 'h-1 flex-1 rounded-full transition-colors duration-300 ' + (i < strength ? colors[strength - 1] : 'bg-white/5');
        });
        label.textContent = labels[strength - 1] || 'Too short';
        label.className = 'text-[10px] ' + (strength <= 1 ? 'text-red-400' : strength <= 2 ? 'text-orange-400' : strength <= 3 ? 'text-yellow-400' : 'text-accent');
    }
</script>
@endpush
