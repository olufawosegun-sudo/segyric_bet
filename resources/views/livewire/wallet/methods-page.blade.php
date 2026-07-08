@php
    $user = auth()->user();
    $methods = \Illuminate\Support\Facades\DB::table('payment_methods')
        ->where('user_id', $user->id)
        ->whereNull('deleted_at')
        ->orderByDesc('is_default')
        ->orderByDesc('created_at')
        ->get();

    $methodIcons = [
        'card' => 'fa-credit-card',
        'bank_account' => 'fa-building-columns',
        'mobile_money' => 'fa-mobile-screen-button',
        'crypto' => 'fa-bitcoin-sign',
        'ussd' => 'fa-hashtag',
    ];
    $methodLabels = [
        'card' => 'Card',
        'bank_account' => 'Bank Account',
        'mobile_money' => 'Mobile Money',
        'crypto' => 'Crypto Wallet',
        'ussd' => 'USSD',
    ];
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Methods — Segyric Wallet</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{--bg:#050816;--bg-card:#0B1120;--bg-elevated:#111827;--border:rgba(255,255,255,0.06);--brand:#00FF88;--brand-dim:rgba(0,255,136,0.08);--ink:#F1F5F9;--ink-muted:#94A3B8;--ink-faint:#475569;--danger:#EF4444;--success:#10B981}
        body{font-family:'Inter',-apple-system,sans-serif;background:var(--bg);color:var(--ink);min-height:100vh;-webkit-font-smoothing:antialiased}
        .wallet-topbar{position:sticky;top:0;z-index:50;background:rgba(5,8,22,0.92);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);padding:0 1.5rem;height:56px;display:flex;align-items:center;justify-content:space-between}
        .wallet-topbar a{color:var(--ink-muted);text-decoration:none;font-weight:600;font-size:0.8125rem;transition:color 0.2s}
        .wallet-topbar a:hover{color:var(--brand)}
        .wallet-main{max-width:560px;margin:0 auto;padding:2rem 1.25rem 6rem}
        .method-card{background:var(--bg-card);border:1px solid var(--border);border-radius:1rem;padding:1.25rem;display:flex;align-items:center;gap:1rem;transition:all 0.2s}
        .method-card:hover{border-color:rgba(255,255,255,0.1)}
        .method-card.default{border-color:rgba(0,255,136,0.15)}
        .empty-state{text-align:center;padding:4rem 1rem;background:var(--bg-card);border:1px solid var(--border);border-radius:1.25rem}
    </style>
</head>
<body>
    <div>
        <div class="wallet-topbar">
            <a href="{{ route('dashboard') }}" style="display:flex;align-items:center;gap:0.5rem;">
                <i class="fas fa-arrow-left" style="font-size:0.75rem;"></i> Back
            </a>
            <span style="font-family:'Outfit',sans-serif;font-weight:800;font-size:0.9375rem;">Payment Methods</span>
            <a href="{{ route('wallet.deposit') }}" style="font-size:0.75rem;color:var(--brand);">
                <i class="fas fa-plus"></i>
            </a>
        </div>

        <div class="wallet-main">

            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;">
                <div>
                    <h1 style="font-family:'Outfit',sans-serif;font-size:1.25rem;font-weight:800;">Payment Methods</h1>
                    <p style="font-size:0.8125rem;color:var(--ink-muted);margin-top:0.25rem;">Manage your saved cards and accounts</p>
                </div>
            </div>

            @if($methods->count() === 0)
                <div class="empty-state">
                    <div style="display:inline-flex;align-items:center;justify-content:center;width:4rem;height:4rem;border-radius:50%;background:var(--bg-elevated);margin-bottom:1rem;">
                        <i class="fas fa-credit-card" style="font-size:1.5rem;color:var(--ink-faint);"></i>
                    </div>
                    <h3 style="font-family:'Outfit',sans-serif;font-size:1.125rem;font-weight:800;margin-bottom:0.5rem;">No payment methods yet</h3>
                    <p style="font-size:0.875rem;color:var(--ink-muted);max-width:20rem;margin:0 auto 1.5rem;">Add a card or bank account to start making deposits and withdrawals.</p>
                    <a href="{{ route('wallet.deposit') }}" style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.75rem 1.5rem;background:var(--brand);color:var(--bg);border-radius:0.75rem;font-weight:800;text-decoration:none;font-size:0.8125rem;">
                        <i class="fas fa-plus" style="font-size:0.75rem;"></i>
                        Add Payment Method
                    </a>
                </div>
            @else
                <div style="display:flex;flex-direction:column;gap:0.75rem;">
                    @foreach($methods as $method)
                        <div class="method-card {{ $method->is_default ? 'default' : '' }}">
                            <div style="width:3rem;height:3rem;border-radius:0.75rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;background:{{ $method->is_default ? 'rgba(0,255,136,0.12)' : 'var(--bg-elevated)' }};">
                                <i class="fas {{ $methodIcons[$method->type] ?? 'fa-wallet' }}"
                                   style="font-size:1.125rem;color:{{ $method->is_default ? 'var(--brand)' : 'var(--ink-muted)' }};"></i>
                            </div>
                            <div style="flex:1;min-width:0;">
                                <div style="display:flex;align-items:center;gap:0.5rem;">
                                    <span style="font-size:0.875rem;font-weight:700;">
                                        {{ $method->brand ? ucfirst($method->brand) : ($methodLabels[$method->type] ?? 'Payment Method') }}
                                        @if($method->last_four)
                                            •••• {{ $method->last_four }}
                                        @endif
                                    </span>
                                    @if($method->is_default)
                                        <span style="font-size:0.625rem;font-weight:700;padding:0.125rem 0.5rem;border-radius:999px;background:var(--brand-dim);color:var(--brand);">Default</span>
                                    @endif
                                </div>
                                <div style="font-size:0.6875rem;color:var(--ink-faint);margin-top:0.25rem;">
                                    {{ $methodLabels[$method->type] ?? ucfirst($method->type) }}
                                    @if($method->bank_name)
                                        · {{ $method->bank_name }}
                                    @endif
                                    @if($method->expires_at)
                                        · Exp {{ \Carbon\Carbon::parse($method->expires_at)->format('M Y') }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Security Note --}}
            <div style="margin-top:2rem;display:flex;align-items:flex-start;gap:0.75rem;padding:1rem;border-radius:1rem;background:var(--brand-dim);border:1px solid rgba(0,255,136,0.06);">
                <i class="fas fa-lock" style="font-size:0.875rem;color:var(--brand);margin-top:0.125rem;flex-shrink:0;"></i>
                <div>
                    <p style="font-size:0.8125rem;font-weight:600;margin-bottom:0.25rem;">Your data is secure</p>
                    <p style="font-size:0.75rem;color:var(--ink-muted);">
                        Card details are tokenized and stored by our PCI DSS Level 1 certified payment processors.
                        Segyric never stores your full card number.
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
