<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\WebhookController;

/*
|--------------------------------------------------------------------------
| Web Routes — SEGYRIC BET
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', function () {
    return view('index');
})->name('home');

// ─── Auth Routes (Guest Only) ─────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/signup', [AuthController::class, 'showRegister'])->name('signup');
    Route::post('/signup', [AuthController::class, 'register'])->name('signup.submit');
});

// ─── Google OAuth Routes ─────────────────────────────
Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

// ─── Authenticated Routes ─────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Legacy Wallet — Deposit & Balance (kept for backward compat)
    Route::post('/deposit', [DashboardController::class, 'deposit'])->name('deposit');
    Route::get('/api/deposit/verify', [DashboardController::class, 'verifyDeposit'])->name('api.deposit.verify');
    Route::post('/withdraw', [DashboardController::class, 'withdraw'])->name('api.withdraw');
    Route::get('/api/balance', [DashboardController::class, 'getBalance'])->name('api.balance');

    // Payment Methods API (JSON — consumed by deposit page)
    Route::get('/api/payment-methods', [\App\Http\Controllers\PaymentMethodController::class, 'index'])->name('api.payment-methods');

    // ─── Wallet Routes ────────────────────────────────
    Route::prefix('wallet')->name('wallet.')->group(function () {
        Route::get('/deposit', fn () => view('livewire.wallet.deposit-page'))->name('deposit');
        Route::get('/withdraw', fn () => view('livewire.wallet.withdraw-page'))->name('withdraw');
        Route::get('/methods', fn () => view('livewire.wallet.methods-page'))->name('methods');
        Route::get('/history', fn () => view('livewire.wallet.history-page'))->name('history');
    });

    // Admin Panel (Section 18) - Protected by admin middleware
    Route::get('/admin', function () {
        $user = auth()->user();
        return view('admin.dashboard', compact('user'));
    })->name('admin.dashboard')->middleware('admin');
});

// ─── Webhooks (No auth — verified by provider signature) ──
Route::post('/webhooks/{provider}', [WebhookController::class, 'handle'])
    ->name('webhooks.handle')
    ->middleware('throttle:120,1');

// API endpoint for live matches (public - with rate limiting)
Route::get('/api/live-matches', [DashboardController::class, 'getLiveMatches'])
    ->name('api.live-matches')
    ->middleware('throttle:60,1'); // 60 requests per minute

