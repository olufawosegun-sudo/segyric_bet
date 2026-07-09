<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Payment Provider
    |--------------------------------------------------------------------------
    */
    'default_provider' => env('PAYMENT_PROVIDER', 'stripe'),

    /*
    |--------------------------------------------------------------------------
    | Provider Registry
    |--------------------------------------------------------------------------
    | Each provider maps to a class, the method types it supports,
    | and the regions where it is available.
    | Adding a new provider = add an entry here. Zero core flow code touched.
    */
    'providers' => [
        'stripe' => [
            'class' => \App\Services\Payments\Providers\StripeCardProvider::class,
            'supports' => ['card', 'apple_pay', 'google_pay', 'bank_transfer', 'instant_bank_transfer'],
            'regions' => ['*'],
        ],
        'open_banking' => [
            'class' => \App\Services\Payments\Providers\OpenBankingProvider::class,
            'supports' => ['bank_transfer', 'instant_bank_transfer', 'open_banking', 'faster_payments', 'sepa_transfer'],
            'regions' => ['GB', 'IE', 'FR', 'DE', 'ES', 'IT', 'NL', 'BE'],
        ],
        'fake' => [
            'class' => \App\Services\Payments\Providers\FakeProvider::class,
            'supports' => ['*'],
            'regions' => ['*'],
            'enabled' => env('PAYMENT_FAKE_ENABLED', true),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment Method Catalog — World-Class Payment Hub
    |--------------------------------------------------------------------------
    | Complete registry of every payment method the platform supports.
    | Admins can enable/disable methods by region, country, or currency
    | without changing any code. The UI reads directly from this catalog.
    |
    | Fields:
    |   name               Human label
    |   description        Subtitle / brands accepted
    |   icon               Font Awesome icon class
    |   icon_prefix         'fas' or 'fab'
    |   speed              instant | minutes | same_day | days
    |   speed_label         Displayed speed text
    |   speed_color         CSS color for speed dot
    |   fee_label           Display string for fee
    |   fee_is_free         bool — whether fee is zero
    |   fee_percent         Numeric fee percentage (for calculations)
    |   countries           ['*'] for global, or ISO alpha-2 codes
    |   currencies          ['*'] for all, or ISO currency codes
    |   currencies_display  Human-readable supported currencies
    |   deposit             bool
    |   withdrawal          bool
    |   device_check        null | 'applePay' | 'googlePay'
    |   badges              [] of 'recommended','popular','new','fastest'
    |   security            Security standard label
    |   min_deposit         Minimum deposit (display value in major currency units)
    |   max_deposit         Maximum deposit (display value in major currency units)
    |   sort                int (lower = higher priority in UI)
    |   enabled             bool — toggle without code changes
    */
    'method_catalog' => [

        // ─────────────────────────────────────────────────────────
        // INSTANT BANK TRANSFER
        // ─────────────────────────────────────────────────────────
        'instant_bank_transfer' => [
            'name' => 'Instant Bank Transfer',
            'description' => 'Direct from your bank — instant confirmation',
            'icon' => 'fa-building-columns',
            'icon_prefix' => 'fas',
            'speed' => 'instant',
            'speed_label' => '⚡ Instant',
            'speed_color' => '#00FF88',
            'fee_label' => 'Free',
            'fee_is_free' => true,
            'fee_percent' => 0,
            'countries' => ['NG', 'GH', 'KE', 'ZA', 'GB', 'US', 'UG', 'TZ', 'RW', 'CM', 'SN'],
            'currencies' => ['NGN', 'GHS', 'KES', 'ZAR', 'GBP', 'USD', 'UGX', 'TZS', 'RWF', 'XAF', 'XOF'],
            'currencies_display' => 'NGN, GHS, KES, ZAR, GBP, USD +5',
            'deposit' => true,
            'withdrawal' => true,
            'device_check' => null,
            'badges' => ['popular'],
            'security' => 'Bank-grade encryption',
            'min_deposit' => 5,
            'max_deposit' => 50000,
            'sort' => 5,
            'enabled' => true,
        ],

        // ─────────────────────────────────────────────────────────
        // USSD
        // ─────────────────────────────────────────────────────────
        'ussd' => [
            'name' => 'USSD',
            'description' => 'Pay via USSD code — no internet needed',
            'icon' => 'fa-hashtag',
            'icon_prefix' => 'fas',
            'speed' => 'minutes',
            'speed_label' => '⏳ 1–2 Minutes',
            'speed_color' => '#F59E0B',
            'fee_label' => 'Free',
            'fee_is_free' => true,
            'fee_percent' => 0,
            'countries' => ['NG', 'GH', 'KE', 'UG', 'TZ', 'ZA', 'CM', 'SN', 'CI', 'BF'],
            'currencies' => ['NGN', 'GHS', 'KES', 'UGX', 'TZS', 'ZAR', 'XAF', 'XOF'],
            'currencies_display' => 'NGN, GHS, KES, ZAR +4',
            'deposit' => true,
            'withdrawal' => false,
            'device_check' => null,
            'badges' => [],
            'security' => 'Bank PIN verified',
            'min_deposit' => 1,
            'max_deposit' => 10000,
            'sort' => 20,
            'enabled' => true,
        ],

        // ─────────────────────────────────────────────────────────
        // CRYPTOCURRENCY
        // ─────────────────────────────────────────────────────────
        'crypto' => [
            'name' => 'Cryptocurrency',
            'description' => 'Bitcoin, Ethereum, USDT, USDC, BNB, Solana',
            'icon' => 'fa-bitcoin-sign',
            'icon_prefix' => 'fas',
            'speed' => 'minutes',
            'speed_label' => '🕒 5–10 Minutes',
            'speed_color' => '#F59E0B',
            'fee_label' => '1%',
            'fee_is_free' => false,
            'fee_percent' => 1.0,
            'countries' => ['*'],
            'currencies' => ['*'],
            'currencies_display' => 'BTC, ETH, USDT, USDC, BNB, SOL',
            'deposit' => true,
            'withdrawal' => true,
            'device_check' => null,
            'badges' => ['new'],
            'security' => 'Blockchain verified',
            'min_deposit' => 10,
            'max_deposit' => 100000,
            'sort' => 18,
            'enabled' => true,
        ],

        // ─────────────────────────────────────────────────────────
        // APPLE PAY
        // ─────────────────────────────────────────────────────────
        'apple_pay' => [
            'name' => 'Apple Pay',
            'description' => 'One-tap deposit from your Apple device',
            'icon' => 'fa-apple',
            'icon_prefix' => 'fab',
            'speed' => 'instant',
            'speed_label' => '⚡ Instant',
            'speed_color' => '#00FF88',
            'fee_label' => '1.5%',
            'fee_is_free' => false,
            'fee_percent' => 1.5,
            'countries' => ['GB', 'IE', 'US', 'CA', 'AU', 'NZ', 'FR', 'DE', 'ES', 'IT', 'NL', 'BE', 'AT', 'CH', 'SE', 'NO', 'DK', 'FI', 'PL', 'CZ', 'PT', 'GR', 'SG', 'HK', 'JP', 'AE', 'SA', 'QA', 'KW', 'BH'],
            'currencies' => ['GBP', 'EUR', 'USD', 'CAD', 'AUD', 'NZD', 'CHF', 'SEK', 'NOK', 'DKK', 'PLN', 'CZK', 'SGD', 'HKD', 'JPY', 'AED', 'SAR', 'QAR'],
            'currencies_display' => 'GBP, EUR, USD, CAD, AUD +13',
            'deposit' => true,
            'withdrawal' => false,
            'device_check' => 'applePay',
            'badges' => ['recommended', 'fastest'],
            'security' => 'Face ID · Touch ID · Tokenized',
            'min_deposit' => 5,
            'max_deposit' => 25000,
            'sort' => 2,
            'enabled' => true,
        ],

        // ─────────────────────────────────────────────────────────
        // GOOGLE PAY
        // ─────────────────────────────────────────────────────────
        'google_pay' => [
            'name' => 'Google Pay',
            'description' => 'Fast checkout with Google on any device',
            'icon' => 'fa-google',
            'icon_prefix' => 'fab',
            'speed' => 'instant',
            'speed_label' => '⚡ Instant',
            'speed_color' => '#00FF88',
            'fee_label' => '1.5%',
            'fee_is_free' => false,
            'fee_percent' => 1.5,
            'countries' => ['*'],
            'currencies' => ['*'],
            'currencies_display' => 'All currencies supported',
            'deposit' => true,
            'withdrawal' => false,
            'device_check' => 'googlePay',
            'badges' => ['recommended'],
            'security' => 'Google · Tokenized · 3D Secure',
            'min_deposit' => 5,
            'max_deposit' => 25000,
            'sort' => 3,
            'enabled' => true,
        ],

        // ─────────────────────────────────────────────────────────
        // PAYPAL
        // ─────────────────────────────────────────────────────────
        'paypal' => [
            'name' => 'PayPal',
            'description' => 'Pay with your PayPal account balance',
            'icon' => 'fa-paypal',
            'icon_prefix' => 'fab',
            'speed' => 'instant',
            'speed_label' => '⚡ Instant',
            'speed_color' => '#00FF88',
            'fee_label' => '2.9%',
            'fee_is_free' => false,
            'fee_percent' => 2.9,
            'countries' => ['GB', 'IE', 'US', 'CA', 'AU', 'NZ', 'FR', 'DE', 'ES', 'IT', 'NL', 'BE', 'AT', 'CH', 'SE', 'NO', 'DK', 'FI', 'PL', 'CZ', 'PT', 'GR', 'RO', 'BG', 'HR', 'HU', 'BR', 'MX', 'IN', 'SG', 'HK', 'JP', 'PH', 'TH'],
            'currencies' => ['GBP', 'EUR', 'USD', 'CAD', 'AUD', 'NZD', 'CHF', 'SEK', 'NOK', 'DKK', 'PLN', 'CZK', 'BRL', 'MXN', 'INR', 'SGD', 'HKD', 'JPY', 'PHP', 'THB'],
            'currencies_display' => 'GBP, EUR, USD, CAD +16',
            'deposit' => true,
            'withdrawal' => true,
            'device_check' => null,
            'badges' => ['popular'],
            'security' => 'PayPal Buyer Protection',
            'min_deposit' => 5,
            'max_deposit' => 50000,
            'sort' => 12,
            'enabled' => true,
        ],

        // ─────────────────────────────────────────────────────────
        // SKRILL
        // ─────────────────────────────────────────────────────────
        'skrill' => [
            'name' => 'Skrill',
            'description' => 'E-wallet for instant deposits worldwide',
            'icon' => 'fa-s',
            'icon_prefix' => 'fas',
            'speed' => 'instant',
            'speed_label' => '⚡ Instant',
            'speed_color' => '#00FF88',
            'fee_label' => '2.5%',
            'fee_is_free' => false,
            'fee_percent' => 2.5,
            'countries' => ['GB', 'IE', 'FR', 'DE', 'ES', 'IT', 'NL', 'BE', 'AT', 'CH', 'SE', 'NO', 'DK', 'FI', 'PL', 'CZ', 'PT', 'GR', 'RO', 'BG', 'HR', 'HU', 'SK', 'SI', 'LT', 'LV', 'EE', 'CA', 'AU', 'NZ', 'IN', 'NG'],
            'currencies' => ['GBP', 'EUR', 'USD', 'CAD', 'AUD', 'NZD', 'CHF', 'SEK', 'NOK', 'DKK', 'PLN', 'CZK', 'INR', 'NGN'],
            'currencies_display' => 'GBP, EUR, USD, NGN +10',
            'deposit' => true,
            'withdrawal' => true,
            'device_check' => null,
            'badges' => [],
            'security' => 'Skrill Verified · 2FA',
            'min_deposit' => 5,
            'max_deposit' => 25000,
            'sort' => 14,
            'enabled' => true,
        ],

        // ─────────────────────────────────────────────────────────
        // NETELLER
        // ─────────────────────────────────────────────────────────
        'neteller' => [
            'name' => 'Neteller',
            'description' => 'Trusted e-wallet with global coverage',
            'icon' => 'fa-n',
            'icon_prefix' => 'fas',
            'speed' => 'instant',
            'speed_label' => '⚡ Instant',
            'speed_color' => '#00FF88',
            'fee_label' => '2.5%',
            'fee_is_free' => false,
            'fee_percent' => 2.5,
            'countries' => ['GB', 'IE', 'FR', 'DE', 'ES', 'IT', 'NL', 'BE', 'AT', 'CH', 'SE', 'NO', 'DK', 'FI', 'PL', 'CZ', 'PT', 'GR', 'RO', 'BG', 'HR', 'HU', 'SK', 'SI', 'LT', 'LV', 'EE', 'CA', 'AU', 'NZ', 'IN', 'NG'],
            'currencies' => ['GBP', 'EUR', 'USD', 'CAD', 'AUD', 'NZD', 'CHF', 'SEK', 'NOK', 'DKK', 'PLN', 'CZK', 'INR', 'NGN'],
            'currencies_display' => 'GBP, EUR, USD, NGN +10',
            'deposit' => true,
            'withdrawal' => true,
            'device_check' => null,
            'badges' => [],
            'security' => 'Neteller Verified · 2FA',
            'min_deposit' => 5,
            'max_deposit' => 25000,
            'sort' => 15,
            'enabled' => true,
        ],

        // ─────────────────────────────────────────────────────────
        // OPEN BANKING (TrueLayer)
        // ─────────────────────────────────────────────────────────
        'open_banking' => [
            'name' => 'Open Banking',
            'description' => 'TrueLayer — direct bank-to-bank, no card needed',
            'icon' => 'fa-lock-open',
            'icon_prefix' => 'fas',
            'speed' => 'instant',
            'speed_label' => '⚡ Instant',
            'speed_color' => '#00FF88',
            'fee_label' => 'Free',
            'fee_is_free' => true,
            'fee_percent' => 0,
            'countries' => ['GB', 'IE', 'FR', 'DE', 'ES', 'IT', 'NL', 'BE', 'AT', 'FI', 'LT', 'EE', 'LV', 'PT', 'PL'],
            'currencies' => ['GBP', 'EUR'],
            'currencies_display' => 'GBP, EUR',
            'deposit' => true,
            'withdrawal' => true,
            'device_check' => null,
            'badges' => ['recommended', 'fastest'],
            'security' => 'FCA Regulated · PSD2 Compliant',
            'min_deposit' => 5,
            'max_deposit' => 100000,
            'sort' => 4,
            'enabled' => true,
        ],

        // ─────────────────────────────────────────────────────────
        // MOBILE MONEY
        // ─────────────────────────────────────────────────────────
        'mobile_money' => [
            'name' => 'Mobile Money',
            'description' => 'MTN MoMo, M-Pesa, Airtel Money, Orange Money',
            'icon' => 'fa-mobile-screen-button',
            'icon_prefix' => 'fas',
            'speed' => 'instant',
            'speed_label' => '⚡ Instant',
            'speed_color' => '#00FF88',
            'fee_label' => '2%',
            'fee_is_free' => false,
            'fee_percent' => 2.0,
            'countries' => ['NG', 'GH', 'KE', 'UG', 'TZ', 'RW', 'CM', 'SN', 'CI', 'BF', 'ML', 'CD', 'ZM', 'MW', 'MZ', 'ZA', 'BJ', 'TG', 'NE', 'GA'],
            'currencies' => ['NGN', 'GHS', 'KES', 'UGX', 'TZS', 'RWF', 'XAF', 'XOF', 'ZMW', 'MWK', 'MZN', 'ZAR', 'CDF'],
            'currencies_display' => 'NGN, GHS, KES, UGX +9',
            'deposit' => true,
            'withdrawal' => true,
            'device_check' => null,
            'badges' => ['popular'],
            'security' => 'Mobile PIN · Carrier verified',
            'min_deposit' => 1,
            'max_deposit' => 25000,
            'sort' => 8,
            'enabled' => true,
        ],

        // ─────────────────────────────────────────────────────────
        // PAYSAFECARD
        // ─────────────────────────────────────────────────────────
        'paysafecard' => [
            'name' => 'Paysafecard',
            'description' => 'Prepaid voucher — no bank account needed',
            'icon' => 'fa-ticket',
            'icon_prefix' => 'fas',
            'speed' => 'instant',
            'speed_label' => '⚡ Instant',
            'speed_color' => '#00FF88',
            'fee_label' => 'Free',
            'fee_is_free' => true,
            'fee_percent' => 0,
            'countries' => ['GB', 'IE', 'FR', 'DE', 'ES', 'IT', 'NL', 'BE', 'AT', 'CH', 'SE', 'NO', 'DK', 'FI', 'PL', 'CZ', 'PT', 'GR', 'RO', 'BG', 'HR', 'HU', 'SK', 'SI', 'CA', 'AU', 'NZ', 'US'],
            'currencies' => ['GBP', 'EUR', 'USD', 'CAD', 'AUD', 'NZD', 'CHF', 'SEK', 'NOK', 'DKK', 'PLN', 'CZK'],
            'currencies_display' => 'GBP, EUR, USD, CAD +8',
            'deposit' => true,
            'withdrawal' => false,
            'device_check' => null,
            'badges' => [],
            'security' => '16-digit PIN · Anonymous',
            'min_deposit' => 5,
            'max_deposit' => 1000,
            'sort' => 22,
            'enabled' => true,
        ],

        // ─────────────────────────────────────────────────────────
        // NEOSURF
        // ─────────────────────────────────────────────────────────
        'neosurf' => [
            'name' => 'Neosurf',
            'description' => 'Prepaid cash voucher from retail stores',
            'icon' => 'fa-barcode',
            'icon_prefix' => 'fas',
            'speed' => 'instant',
            'speed_label' => '⚡ Instant',
            'speed_color' => '#00FF88',
            'fee_label' => 'Free',
            'fee_is_free' => true,
            'fee_percent' => 0,
            'countries' => ['FR', 'BE', 'CA', 'AU', 'NZ', 'CH', 'IT', 'ES', 'PT', 'GB', 'IE', 'DE', 'AT', 'PL'],
            'currencies' => ['EUR', 'GBP', 'CAD', 'AUD', 'NZD', 'CHF', 'PLN'],
            'currencies_display' => 'EUR, GBP, CAD, AUD +3',
            'deposit' => true,
            'withdrawal' => false,
            'device_check' => null,
            'badges' => ['new'],
            'security' => '10-digit PIN · Anonymous',
            'min_deposit' => 10,
            'max_deposit' => 1000,
            'sort' => 23,
            'enabled' => true,
        ],

        // ─────────────────────────────────────────────────────────
        // SEPA BANK TRANSFER
        // ─────────────────────────────────────────────────────────
        'sepa_transfer' => [
            'name' => 'SEPA Bank Transfer',
            'description' => 'EUR bank transfer across the Eurozone',
            'icon' => 'fa-landmark',
            'icon_prefix' => 'fas',
            'speed' => 'days',
            'speed_label' => '📅 1–3 Business Days',
            'speed_color' => '#60A5FA',
            'fee_label' => 'Free',
            'fee_is_free' => true,
            'fee_percent' => 0,
            'countries' => ['FR', 'DE', 'ES', 'IT', 'NL', 'BE', 'AT', 'PT', 'GR', 'IE', 'FI', 'LU', 'SK', 'SI', 'LT', 'LV', 'EE', 'MT', 'CY'],
            'currencies' => ['EUR'],
            'currencies_display' => 'EUR only',
            'deposit' => true,
            'withdrawal' => true,
            'device_check' => null,
            'badges' => [],
            'security' => 'IBAN verified · SEPA compliant',
            'min_deposit' => 10,
            'max_deposit' => 250000,
            'sort' => 25,
            'enabled' => true,
        ],

        // ─────────────────────────────────────────────────────────
        // FASTER PAYMENTS (UK)
        // ─────────────────────────────────────────────────────────
        'faster_payments' => [
            'name' => 'Faster Payments',
            'description' => 'UK bank-to-bank — arrives in seconds',
            'icon' => 'fa-bolt',
            'icon_prefix' => 'fas',
            'speed' => 'instant',
            'speed_label' => '⚡ Instant',
            'speed_color' => '#00FF88',
            'fee_label' => 'Free',
            'fee_is_free' => true,
            'fee_percent' => 0,
            'countries' => ['GB'],
            'currencies' => ['GBP'],
            'currencies_display' => 'GBP only',
            'deposit' => true,
            'withdrawal' => true,
            'device_check' => null,
            'badges' => ['fastest'],
            'security' => 'FCA Regulated · Sort Code verified',
            'min_deposit' => 5,
            'max_deposit' => 250000,
            'sort' => 6,
            'enabled' => true,
        ],

        // ─────────────────────────────────────────────────────────
        // VIRTUAL CARDS
        // ─────────────────────────────────────────────────────────
        'virtual_card' => [
            'name' => 'Virtual Card',
            'description' => 'Pay with a virtual debit card (Chipper, Kuda, etc.)',
            'icon' => 'fa-id-card',
            'icon_prefix' => 'fas',
            'speed' => 'instant',
            'speed_label' => '⚡ Instant',
            'speed_color' => '#00FF88',
            'fee_label' => '1%',
            'fee_is_free' => false,
            'fee_percent' => 1.0,
            'countries' => ['NG', 'GH', 'KE', 'ZA', 'UG', 'TZ', 'RW'],
            'currencies' => ['NGN', 'GHS', 'KES', 'ZAR', 'UGX', 'TZS', 'USD'],
            'currencies_display' => 'NGN, GHS, KES, ZAR, USD +2',
            'deposit' => true,
            'withdrawal' => false,
            'device_check' => null,
            'badges' => ['new'],
            'security' => 'Tokenized · Disposable',
            'min_deposit' => 5,
            'max_deposit' => 10000,
            'sort' => 16,
            'enabled' => true,
        ],

        // ─────────────────────────────────────────────────────────
        // DIGITAL WALLETS (Venmo, Cash App, Alipay, WeChat Pay)
        // ─────────────────────────────────────────────────────────
        'digital_wallet' => [
            'name' => 'Digital Wallets',
            'description' => 'Venmo, Cash App, Alipay, WeChat Pay',
            'icon' => 'fa-wallet',
            'icon_prefix' => 'fas',
            'speed' => 'instant',
            'speed_label' => '⚡ Instant',
            'speed_color' => '#00FF88',
            'fee_label' => '2%',
            'fee_is_free' => false,
            'fee_percent' => 2.0,
            'countries' => ['US', 'CN', 'HK', 'SG', 'JP', 'KR', 'TH', 'MY', 'ID', 'PH', 'VN', 'IN', 'AE', 'SA'],
            'currencies' => ['USD', 'CNY', 'HKD', 'SGD', 'JPY', 'KRW', 'THB', 'MYR', 'IDR', 'PHP', 'VND', 'INR', 'AED', 'SAR'],
            'currencies_display' => 'USD, CNY, JPY, INR +10',
            'deposit' => true,
            'withdrawal' => true,
            'device_check' => null,
            'badges' => ['new'],
            'security' => 'Wallet-specific · 2FA',
            'min_deposit' => 5,
            'max_deposit' => 25000,
            'sort' => 13,
            'enabled' => true,
        ],

        // ─────────────────────────────────────────────────────────
        // REGIONAL PAYMENT PROVIDERS
        // ─────────────────────────────────────────────────────────
        'regional' => [
            'name' => 'Regional Providers',
            'description' => 'Flutterwave, Paystack, Razorpay, iDEAL, Boleto',
            'icon' => 'fa-globe',
            'icon_prefix' => 'fas',
            'speed' => 'instant',
            'speed_label' => '⚡ Instant',
            'speed_color' => '#00FF88',
            'fee_label' => '1.5%',
            'fee_is_free' => false,
            'fee_percent' => 1.5,
            'countries' => ['NG', 'GH', 'KE', 'ZA', 'UG', 'TZ', 'RW', 'CM', 'SN', 'CI', 'IN', 'NL', 'BR', 'MX', 'CO', 'AR', 'CL', 'PE', 'PH', 'ID', 'MY', 'TH', 'VN', 'PK', 'BD', 'EG', 'MA', 'TN'],
            'currencies' => ['NGN', 'GHS', 'KES', 'ZAR', 'UGX', 'TZS', 'INR', 'EUR', 'BRL', 'MXN', 'COP', 'ARS', 'CLP', 'PEN', 'PHP', 'IDR', 'MYR', 'THB', 'VND', 'PKR', 'BDT', 'EGP', 'MAD', 'TND'],
            'currencies_display' => 'NGN, INR, BRL, PHP +20',
            'deposit' => true,
            'withdrawal' => true,
            'device_check' => null,
            'badges' => [],
            'security' => 'PCI DSS · Local regulation',
            'min_deposit' => 1,
            'max_deposit' => 50000,
            'sort' => 17,
            'enabled' => true,
        ],

        // ─────────────────────────────────────────────────────────
        // CARD (Visa, Mastercard, Verve, Amex) — Global default
        // ─────────────────────────────────────────────────────────
        'card' => [
            'name' => 'Debit / Credit Card',
            'description' => 'Visa, Mastercard, Verve, American Express',
            'icon' => 'fa-credit-card',
            'icon_prefix' => 'fas',
            'speed' => 'instant',
            'speed_label' => '⚡ Instant',
            'speed_color' => '#00FF88',
            'fee_label' => '1.5%',
            'fee_is_free' => false,
            'fee_percent' => 1.5,
            'countries' => ['*'],
            'currencies' => ['*'],
            'currencies_display' => 'All currencies supported',
            'deposit' => true,
            'withdrawal' => true,
            'device_check' => null,
            'badges' => ['popular'],
            'security' => 'PCI DSS · 3D Secure 2.0',
            'min_deposit' => 5,
            'max_deposit' => 50000,
            'sort' => 10,
            'enabled' => true,
        ],

        // ─────────────────────────────────────────────────────────
        // BANK TRANSFER (traditional, slower)
        // ─────────────────────────────────────────────────────────
        'bank_transfer' => [
            'name' => 'Bank Transfer',
            'description' => 'Traditional bank wire transfer',
            'icon' => 'fa-building-columns',
            'icon_prefix' => 'fas',
            'speed' => 'same_day',
            'speed_label' => '🏦 Same Day',
            'speed_color' => '#60A5FA',
            'fee_label' => 'Free',
            'fee_is_free' => true,
            'fee_percent' => 0,
            'countries' => ['*'],
            'currencies' => ['*'],
            'currencies_display' => 'All currencies supported',
            'deposit' => true,
            'withdrawal' => true,
            'device_check' => null,
            'badges' => [],
            'security' => 'Bank-grade · SWIFT verified',
            'min_deposit' => 10,
            'max_deposit' => 500000,
            'sort' => 26,
            'enabled' => true, // Disabled: Instant Bank Transfer preferred
        ],

        // ─────────────────────────────────────────────────────────
        // GIFT CARD
        // ─────────────────────────────────────────────────────────
        'gift_card' => [
            'name' => 'Gift Card',
            'description' => 'Amazon, iTunes, Steam, Google Play cards',
            'icon' => 'fa-gift',
            'icon_prefix' => 'fas',
            'speed' => 'minutes',
            'speed_label' => '⏳ 1–2 Minutes',
            'speed_color' => '#F59E0B',
            'fee_label' => 'Free',
            'fee_is_free' => true,
            'fee_percent' => 0,
            'countries' => ['NG', 'US', 'GB', 'CA', 'AU', 'GH', 'KE'],
            'currencies' => ['NGN', 'USD', 'GBP', 'CAD', 'AUD', 'GHS', 'KES'],
            'currencies_display' => 'NGN, USD, GBP +4',
            'deposit' => true,
            'withdrawal' => false,
            'device_check' => null,
            'badges' => [],
            'security' => 'Voucher PIN · OTP verified',
            'min_deposit' => 5,
            'max_deposit' => 1000,
            'sort' => 30,
            'enabled' => false, // Disabled by default — enable via admin
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Deposit Limits (per currency, in minor units)
    |--------------------------------------------------------------------------
    | Override global min/max from the catalog per currency.
    */
    'deposit_limits' => [
        'NGN' => ['min' => 50000,  'max' => 1000000000],
        'GBP' => ['min' => 500,    'max' => 25000000],
        'USD' => ['min' => 500,    'max' => 25000000],
        'EUR' => ['min' => 500,    'max' => 25000000],
        'GHS' => ['min' => 5000,   'max' => 500000000],
        'KES' => ['min' => 50000,  'max' => 5000000000],
        'ZAR' => ['min' => 5000,   'max' => 500000000],
    ],

    /*
    |--------------------------------------------------------------------------
    | Quick-Amount Chips (per currency, in minor units)
    |--------------------------------------------------------------------------
    */
    'quick_amounts' => [
        'NGN' => [100000, 250000, 500000, 1000000, 2500000],
        'GBP' => [1000, 2500, 5000, 10000, 25000],
        'USD' => [1000, 2500, 5000, 10000, 25000],
        'EUR' => [1000, 2500, 5000, 10000, 25000],
        'KES' => [50000, 100000, 500000, 1000000, 5000000],
        'GHS' => [5000, 10000, 50000, 100000, 500000],
        'ZAR' => [5000, 10000, 25000, 50000, 100000],
    ],

    /*
    |--------------------------------------------------------------------------
    | Feature Flags — toggle methods without code changes
    |--------------------------------------------------------------------------
    */
    'feature_flags' => [
        'crypto' => env('FEATURE_CRYPTO', true),
        'gift_cards' => env('FEATURE_GIFT_CARDS', false),
        'mobile_money' => env('FEATURE_MOBILE_MONEY', true),
        'open_banking' => env('FEATURE_OPEN_BANKING', true),
        'paysafecard' => env('FEATURE_PAYSAFECARD', true),
        'neosurf' => env('FEATURE_NEOSURF', true),
        'sepa_transfer' => env('FEATURE_SEPA_TRANSFER', true),
        'faster_payments' => env('FEATURE_FASTER_PAYMENTS', true),
        'virtual_card' => env('FEATURE_VIRTUAL_CARD', true),
        'digital_wallet' => env('FEATURE_DIGITAL_WALLET', true),
        'regional' => env('FEATURE_REGIONAL', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Security
    |--------------------------------------------------------------------------
    */
    'security' => [
        'device_trust_days' => 30,
        'payment_intent_expiry_minutes' => 15,
        'reconciliation_delay_minutes' => 10,
        'webhook_tolerance_seconds' => 300,
        'enforce_kyc_above' => 100000, // minor units — require KYC for deposits above this
        'daily_deposit_limit' => 5000000, // minor units
        'monthly_deposit_limit' => 50000000, // minor units
    ],

    /*
    |--------------------------------------------------------------------------
    | Fees (legacy — use method_catalog instead)
    |--------------------------------------------------------------------------
    */
    'fees' => [
        'card' => ['type' => 'percentage', 'value' => 150],
        'bank_transfer' => ['type' => 'flat', 'value' => 0],
        'instant_bank_transfer' => ['type' => 'flat', 'value' => 0],
        'apple_pay' => ['type' => 'percentage', 'value' => 150],
        'google_pay' => ['type' => 'percentage', 'value' => 150],
        'mobile_money' => ['type' => 'percentage', 'value' => 200],
        'paypal' => ['type' => 'percentage', 'value' => 290],
        'skrill' => ['type' => 'percentage', 'value' => 250],
        'neteller' => ['type' => 'percentage', 'value' => 250],
        'crypto' => ['type' => 'percentage', 'value' => 100],
        'ussd' => ['type' => 'flat', 'value' => 0],
        'open_banking' => ['type' => 'flat', 'value' => 0],
        'paysafecard' => ['type' => 'flat', 'value' => 0],
        'neosurf' => ['type' => 'flat', 'value' => 0],
        'sepa_transfer' => ['type' => 'flat', 'value' => 0],
        'faster_payments' => ['type' => 'flat', 'value' => 0],
        'virtual_card' => ['type' => 'percentage', 'value' => 100],
        'digital_wallet' => ['type' => 'percentage', 'value' => 200],
        'regional' => ['type' => 'percentage', 'value' => 150],
        'gift_card' => ['type' => 'flat', 'value' => 0],
    ],

    /*
    |--------------------------------------------------------------------------
    | Feature Flags — Enable/Disable Payment Methods
    |--------------------------------------------------------------------------
    | Toggle payment methods on/off without touching the catalog.
    | Methods with a featureFlag() in the enum check this array.
    | Set to true to enable, false to disable.
    */
    'feature_flags' => [
        'crypto'            => env('PAYMENTS_CRYPTO_ENABLED', true),
        'mobile_money'      => env('PAYMENTS_MOBILE_MONEY_ENABLED', true),
        'open_banking'      => env('PAYMENTS_OPEN_BANKING_ENABLED', true),
        'paysafecard'       => env('PAYMENTS_PAYSAFECARD_ENABLED', true),
        'neosurf'           => env('PAYMENTS_NEOSURF_ENABLED', true),
        'sepa_transfer'     => env('PAYMENTS_SEPA_ENABLED', true),
        'faster_payments'   => env('PAYMENTS_FASTER_PAYMENTS_ENABLED', true),
        'virtual_card'      => env('PAYMENTS_VIRTUAL_CARD_ENABLED', true),
        'digital_wallet'    => env('PAYMENTS_DIGITAL_WALLET_ENABLED', true),
        'regional'          => env('PAYMENTS_REGIONAL_ENABLED', true),
        'gift_cards'        => env('PAYMENTS_GIFT_CARDS_ENABLED', false),
    ],

];
