# 🎰 Segyric Bet — Premium Betting & Payments Platform

[![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue.svg)](https://php.net)
[![Livewire](https://img.shields.io/badge/Livewire-4.x-pink.svg)](https://livewire.laravel.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind-3.x-38bdf8.svg)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

> **A modern sports betting platform showcasing enterprise-grade Laravel development**

Segyric Bet is a modern, high-performance sports betting and transaction gateway demonstration platform built with Laravel, Livewire, Alpine.js, and Tailwind CSS. The application showcases advanced betting UI components alongside a robust, enterprise-grade payment integration architecture.

> **⚠️ Demo Project**: This is a demonstration platform showcasing modern Laravel development practices and payment integration patterns. Not intended for production gambling operations without proper licensing and regulatory compliance.

## 📑 Table of Contents

- [Quick Start](#-quick-start)
- [Screenshots](#-screenshots)
- [Key Features](#-key-features)
- [Technical Summary](#-technical-summary)
- [Architectural Summary](#️-architectural-summary)
- [Installation Guide](#️-how-to-run-the-project)
- [Testing](#-testing-the-project)
- [Contributing](#-contributing)
- [License](#-license)

---

## ⚡ Quick Start

```bash
# 1. Clone and install
git clone https://github.com/olufawosegun-sudo/segyric_bet.git
cd segyric_bet
composer install && npm install

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Initialize database
php artisan migrate --seed

# 4. Start development server
composer dev
```

Visit `http://localhost:8000` 🎉

---

## ✨ Key Features

### 🎯 Betting System
- **Live Odds Integration** - Real-time odds from The Odds API
- **Multi-Sport Support** - 39+ sports categories
- **Bet Slip Management** - Accumulator & single bet support
- **Live Match Tracking** - Real-time score updates

### 💳 Payment Processing
- **Multi-Provider Support** - Stripe, Open Banking, and more
- **Tokenization** - Secure card storage with PCI compliance
- **Idempotency Protection** - Prevents duplicate transactions
- **2FA Withdrawals** - Enhanced security for payouts

### 🔐 Security Features
- **KYC Tier System** - Progressive verification levels
- **Device Trust Tracking** - 30-day device fingerprinting
- **Audit Trail** - Immutable payment history logging
- **Deposit Limits** - Responsible gambling controls

### 💰 Wallet Management
- **Multi-Currency Support** - Dynamic currency handling
- **Zero Float Math** - `Brick\Math` for precision
- **Transaction History** - Complete audit trail
- **Bonus Balance Tracking** - Separate bonus funds management

---

## 📸 Screenshots

### Homepage with Live Matches
![Homepage](docs/images/homepage-preview.png)
*Real-time sports odds and live match tracking*

### Secure Payment Integration
![Payments](docs/images/payment-methods.png)
*Multiple payment providers with dynamic routing*

### User Dashboard
![Dashboard](docs/images/dashboard-preview.png)
*Comprehensive wallet management and transaction history*

> **Note**: Screenshots coming soon! Run `composer dev` to see the live interface.

---

## 🚀 Technical Summary

Segyric Bet utilizes a modern full-stack PHP/JS ecosystem designed for high performance, strict data integrity, and cross-platform responsive design:

- **Backend Framework**: Laravel 12.x running on PHP 8.2+
- **Frontend Stack**: Livewire 4.x (Volt), Alpine.js, Tailwind CSS (Vite compiler integration), and Font Awesome icons
- **State Management & Interactivity**: Heavy utilization of Alpine.js for instantaneous UI state transitions, touch-friendly swipe sliders, and responsive tab interactions
- **Database Layer**: SQLite (configured for lightweight local deployment) using Laravel Eloquent ORM with strict relationship integrity
- **Financial Accuracy**: Monad-like immutable [Money](app/ValueObjects/Money.php) value object wrapping `Brick\Math\BigInteger` to store monetary values in minor units (e.g. cents/pence/kobo). **Zero float math is performed across the payments engine** to eliminate precision rounding errors.
- **Idempotency & Security**: Every payment request is guarded by [IdempotencyKey](app/Models/IdempotencyKey.php) and verified against active [DepositLimit](app/Models/DepositLimit.php) and [KycCheck](app/Models/KycCheck.php) tiers.
- **Device & Geolocation Tracking**: Uses [DeviceTrustService](app/Services/Security/DeviceTrustService.php) to profile browser signatures (User-Agent + IP Subnet + Accept-Language) and trust devices for 30 days.

---

## 🏛️ Architectural Summary

The system is designed with high decoupling, allowing new payment methods, providers, and countries to be registered cleanly through configuration without touching core flow controllers.

### 1. Payment Provider Registry Pattern
The payment flow relies on the [PaymentProviderInterface](app/Contracts/PaymentProviderInterface.php). Providers like [StripeCardProvider](app/Services/Payments/Providers/StripeCardProvider.php), [OpenBankingProvider](app/Services/Payments/Providers/OpenBankingProvider.php), and [FakeProvider](app/Services/Payments/Providers/FakeProvider.php) are registered under `config/payments.php`. The [PaymentProviderRegistry](app/Services/Payments/PaymentProviderRegistry.php) dynamically resolves the best provider class matching a transaction's payment method and geographical region.

### 2. Config-Driven Dynamic Payment Catalog
The frontend payment methods listing is driven by [PaymentMethodCatalog](app/Services/Payments/PaymentMethodCatalog.php) and prioritized by [PaymentMethodResolver](app/Services/Payments/PaymentMethodResolver.php). Available methods are filtered on-the-fly based on:
- User country (ISO 3166-1 alpha-2)
- User currency
- Browser device capabilities (e.g., Apple Pay or Google Pay Javascript checks)
- Feature flags toggleable in config
- Dynamic ranking algorithms (boosting last-used, fastest, or cheapest methods)

### 3. State Machine & Immutable Auditing
The lifecycle of deposits and withdrawals is strictly managed by [PaymentStateMachine](app/Services/PaymentStateMachine.php). Only verified state transitions (e.g. `Created` → `RequiresAction` → `Processing` → `Succeeded`) are permitted. Every transaction and status transition appends a detailed entry to [PaymentAudit](app/Models/PaymentAudit.php) for a tamper-proof ledger trail.

---

## 🛠️ How to Run the Project

### Prerequisites
- **PHP**: ^8.2 (with SQLite extensions enabled)
- **Composer**: Dependency Manager for PHP
- **Node.js & npm**: For compiling frontend assets

### 1. Installation
Clone the repository and install backend and frontend dependencies:
```bash
composer install
npm install
```

### 2. Environment Configuration
Copy the sample environment file and generate the application security key:
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Initialization
Ensure the SQLite database file exists and run the database migrations and seeders:
```bash
# On Windows PowerShell
New-Item -ItemType File -Path database/database.sqlite -Force

# Run migrations
php artisan migrate --seed
```

### 4. Fetch / Sync Live Sports Matches
Segyric Bet features a simulated command that syncs live matches and odds from The Odds API (or falls back to built-in sports data if the API key is not configured):
```bash
php artisan sports:fetch
```

### 5. Running the Application
A custom composer script is defined in `composer.json` to concurrently spin up the web server, the queue listener, tail log stream, and the Vite compilation server:
```bash
composer dev
```
Open your browser and navigate to `http://localhost:8000`.

---

## 🧪 Testing the Project

Feature tests cover API validation, dynamic payment method parity, and backend provider resolution logic.

To run the automated suite:
```bash
php artisan test
```

For checking specific payment parity features:
```bash
php artisan test --filter=PaymentMethodParityTest
```

---

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request. For major changes:

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'feat: Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Commit Convention
We follow [Conventional Commits](https://www.conventionalcommits.org/):
- `feat:` - New features
- `fix:` - Bug fixes
- `docs:` - Documentation changes
- `refactor:` - Code refactoring
- `test:` - Test additions/updates

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](LICENSE).

---

## 🙏 Acknowledgments

- **Laravel Team** - For the amazing framework
- **Livewire** - For reactive components
- **The Odds API** - For sports data
- **Stripe** - For payment infrastructure
- **Tailwind CSS** - For the design system

---

## 📞 Contact & Support

- **Developer**: [@olufawosegun-sudo](https://github.com/olufawosegun-sudo)
- **Issues**: [GitHub Issues](https://github.com/olufawosegun-sudo/segyric_bet/issues)
- **Discussions**: [GitHub Discussions](https://github.com/olufawosegun-sudo/segyric_bet/discussions)

---

## ⚖️ Legal Disclaimer

This software is provided for **educational and demonstration purposes only**. Operating a real-money betting platform requires:
- Proper gambling licenses
- Regulatory compliance
- Age verification systems
- Responsible gambling measures
- Legal counsel

The developers assume no liability for misuse of this software.

---

**Made with ❤️ and Laravel**

