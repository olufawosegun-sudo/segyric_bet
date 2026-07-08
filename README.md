# Segyric Bet — Premium Betting & Payments Platform

Segyric Bet is a modern, high-performance sports betting and transaction gateway demonstration platform built with Laravel, Livewire, Alpine.js, and Tailwind CSS. The application showcases advanced betting UI components alongside a robust, enterprise-grade payment integration architecture.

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

