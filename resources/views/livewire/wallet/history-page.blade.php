@php
    $user = auth()->user();
    $wallet = \Illuminate\Support\Facades\DB::table('wallets')->where('user_id', $user->id)->first();
    $currency = $user->currency ?? 'NGN';
    $symbols = ['USD'=>'$','EUR'=>'€','GBP'=>'£','NGN'=>'₦','GHS'=>'GH₵','KES'=>'KSh','ZAR'=>'R'];
    $currencySymbol = $symbols[strtoupper($currency)] ?? $currency;

    // Fetch deposits
    $deposits = \Illuminate\Support\Facades\DB::table('deposits')
        ->where('user_id', $user->id)
        ->orderByDesc('created_at')
        ->limit(50)
        ->get()
        ->map(fn($d) => (object)[
            'id' => $d->id,
            'type' => 'deposit',
            'reference' => $d->reference,
            'amount_minor' => $d->amount_minor,
            'currency' => $d->currency,
            'fee_minor' => $d->fee_minor,
            'status' => $d->status,
            'provider' => $d->provider,
            'created_at' => $d->created_at,
        ]);

    // Fetch withdrawals
    $withdrawals = \Illuminate\Support\Facades\DB::table('withdrawals')
        ->where('user_id', $user->id)
        ->orderByDesc('created_at')
        ->limit(50)
        ->get()
        ->map(fn($w) => (object)[
            'id' => $w->id,
            'type' => 'withdrawal',
            'reference' => $w->reference,
            'amount_minor' => $w->amount_minor,
            'currency' => $w->currency,
            'fee_minor' => $w->fee_minor,
            'status' => $w->status,
            'provider' => $w->provider,
            'created_at' => $w->created_at,
        ]);

    $allTransactions = $deposits->merge($withdrawals)->sortByDesc('created_at');

    $totalDeposited = $deposits->where('status', 'completed')->sum('amount_minor');
    $totalWithdrawn = $withdrawals->where('status', 'completed')->sum('amount_minor');
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History — Segyric Wallet</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{--bg:#050816;--bg-card:#0B1120;--bg-elevated:#111827;--border:rgba(255,255,255,0.06);--brand:#00FF88;--brand-dim:rgba(0,255,136,0.08);--ink:#F1F5F9;--ink-muted:#94A3B8;--ink-faint:#475569;--danger:#EF4444;--warning:#F59E0B;--success:#10B981;--info:#3B82F6}
        body{font-family:'Inter',-apple-system,sans-serif;background:var(--bg);color:var(--ink);min-height:100vh;-webkit-font-smoothing:antialiased}
        .wallet-topbar{position:sticky;top:0;z-index:50;background:rgba(5,8,22,0.92);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);padding:0 1.5rem;height:56px;display:flex;align-items:center;justify-content:space-between}
        .wallet-topbar a{color:var(--ink-muted);text-decoration:none;font-weight:600;font-size:0.8125rem;transition:color 0.2s}
        .wallet-topbar a:hover{color:var(--brand)}
        .wallet-main{max-width:680px;margin:0 auto;padding:2rem 1.25rem 6rem}
        .stat-card{background:var(--bg-card);border:1px solid var(--border);border-radius:1rem;padding:1.25rem}
        .filter-btn{padding:0.5rem 1rem;border-radius:0.75rem;font-size:0.8125rem;font-weight:600;border:none;cursor:pointer;transition:all 0.2s;background:transparent;color:var(--ink-muted)}
        .filter-btn.active{background:var(--brand-dim);color:var(--brand)}
        .filter-btn:hover{color:var(--ink)}
        .tx-row{display:flex;align-items:center;gap:0.875rem;padding:1rem 1.25rem;border-bottom:1px solid rgba(255,255,255,0.03);transition:background 0.15s}
        .tx-row:last-child{border-bottom:none}
        .tx-row:hover{background:rgba(255,255,255,0.015)}
        .status-pill{display:inline-flex;align-items:center;gap:0.25rem;padding:0.1875rem 0.5rem;border-radius:999px;font-size:0.625rem;font-weight:700;text-transform:uppercase;letter-spacing:0.03em}
        .status-pill .dot{width:5px;height:5px;border-radius:50%}
        .status-pill.completed{background:rgba(16,185,129,0.1);color:#34D399}.status-pill.completed .dot{background:#34D399}
        .status-pill.failed,.status-pill.expired{background:rgba(239,68,68,0.1);color:#FCA5A5}.status-pill.failed .dot,.status-pill.expired .dot{background:#FCA5A5}
        .status-pill.created,.status-pill.processing{background:rgba(245,158,11,0.1);color:#FCD34D}.status-pill.created .dot,.status-pill.processing .dot{background:#FCD34D}
        .empty-state{text-align:center;padding:4rem 1rem}
    </style>
</head>
<body>
    <div x-data="{ filter: 'all', search: '' }">

        <div class="wallet-topbar">
            <a href="{{ route('dashboard') }}" style="display:flex;align-items:center;gap:0.5rem;">
                <i class="fas fa-arrow-left" style="font-size:0.75rem;"></i> Back
            </a>
            <span style="font-family:'Outfit',sans-serif;font-weight:800;font-size:0.9375rem;">Transaction History</span>
            <span></span>
        </div>

        <div class="wallet-main">

            {{-- Stats --}}
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:0.75rem;margin-bottom:1.5rem;">
                <div class="stat-card">
                    <div style="font-size:0.6875rem;color:var(--ink-muted);font-weight:500;margin-bottom:0.375rem;">Total Deposited</div>
                    <div style="font-size:1.125rem;font-weight:800;font-family:'JetBrains Mono',monospace;color:var(--success);">
                        {{ $currencySymbol }}{{ number_format($totalDeposited / 100, 2) }}
                    </div>
                </div>
                <div class="stat-card">
                    <div style="font-size:0.6875rem;color:var(--ink-muted);font-weight:500;margin-bottom:0.375rem;">Total Withdrawn</div>
                    <div style="font-size:1.125rem;font-weight:800;font-family:'JetBrains Mono',monospace;">
                        {{ $currencySymbol }}{{ number_format($totalWithdrawn / 100, 2) }}
                    </div>
                </div>
                <div class="stat-card">
                    <div style="font-size:0.6875rem;color:var(--ink-muted);font-weight:500;margin-bottom:0.375rem;">Transactions</div>
                    <div style="font-size:1.125rem;font-weight:800;font-family:'JetBrains Mono',monospace;">
                        {{ $allTransactions->count() }}
                    </div>
                </div>
            </div>

            {{-- Filters --}}
            <div style="display:flex;gap:0.375rem;padding:0.25rem;background:var(--bg-card);border-radius:0.875rem;border:1px solid var(--border);margin-bottom:1rem;">
                <button class="filter-btn" :class="{'active': filter === 'all'}" @click="filter = 'all'">All</button>
                <button class="filter-btn" :class="{'active': filter === 'deposit'}" @click="filter = 'deposit'">Deposits</button>
                <button class="filter-btn" :class="{'active': filter === 'withdrawal'}" @click="filter = 'withdrawal'">Withdrawals</button>
            </div>

            {{-- Search --}}
            <div style="position:relative;margin-bottom:1.25rem;">
                <i class="fas fa-search" style="position:absolute;left:1rem;top:50%;transform:translateY(-50%);font-size:0.75rem;color:var(--ink-faint);"></i>
                <input type="text" x-model="search" placeholder="Search by reference..."
                       style="width:100%;padding:0.75rem 1rem 0.75rem 2.5rem;border-radius:0.75rem;background:var(--bg-card);border:1px solid var(--border);color:var(--ink);font-size:0.8125rem;outline:none;"
                       @focus="$el.style.borderColor='rgba(0,255,136,0.3)'" @blur="$el.style.borderColor='rgba(255,255,255,0.06)'">
            </div>

            {{-- Transaction List --}}
            @if($allTransactions->count() === 0)
                <div class="empty-state">
                    <div style="display:inline-flex;align-items:center;justify-content:center;width:4rem;height:4rem;border-radius:50%;background:var(--bg-card);margin-bottom:1rem;">
                        <i class="fas fa-clock" style="font-size:1.5rem;color:var(--ink-faint);"></i>
                    </div>
                    <h3 style="font-family:'Outfit',sans-serif;font-size:1.125rem;font-weight:800;margin-bottom:0.5rem;">No transactions yet</h3>
                    <p style="font-size:0.875rem;color:var(--ink-muted);">Your deposit and withdrawal history will appear here.</p>
                    <a href="{{ route('wallet.deposit') }}" style="display:inline-block;margin-top:1.5rem;padding:0.75rem 1.5rem;background:var(--brand);color:var(--bg);border-radius:0.75rem;font-weight:800;text-decoration:none;font-size:0.8125rem;">Make First Deposit</a>
                </div>
            @else
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:1rem;overflow:hidden;">
                    @foreach($allTransactions as $tx)
                        <div class="tx-row"
                             x-show="(filter === 'all' || filter === '{{ $tx->type }}') && (search === '' || '{{ strtolower($tx->reference) }}'.includes(search.toLowerCase()))">
                            {{-- Icon --}}
                            <div style="width:2.5rem;height:2.5rem;border-radius:0.625rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;background:{{ $tx->type === 'deposit' ? 'rgba(16,185,129,0.1)' : 'rgba(59,130,246,0.1)' }};">
                                <i class="fas {{ $tx->type === 'deposit' ? 'fa-arrow-down' : 'fa-arrow-up' }}"
                                   style="font-size:0.75rem;color:{{ $tx->type === 'deposit' ? 'var(--success)' : 'var(--info)' }};"></i>
                            </div>

                            {{-- Details --}}
                            <div style="flex:1;min-width:0;">
                                <div style="display:flex;align-items:center;gap:0.5rem;">
                                    <span style="font-size:0.8125rem;font-weight:700;">{{ $tx->type === 'deposit' ? 'Deposit' : 'Withdrawal' }}</span>
                                    <span class="status-pill {{ $tx->status }}">
                                        <span class="dot"></span>
                                        {{ ucfirst($tx->status) }}
                                    </span>
                                </div>
                                <div style="display:flex;align-items:center;gap:0.375rem;font-size:0.6875rem;color:var(--ink-faint);margin-top:0.25rem;">
                                    <span>{{ \Carbon\Carbon::parse($tx->created_at)->format('M j, g:i A') }}</span>
                                    <span>·</span>
                                    <span style="font-family:'JetBrains Mono',monospace;">{{ $tx->reference }}</span>
                                </div>
                            </div>

                            {{-- Amount --}}
                            <div style="text-align:right;flex-shrink:0;">
                                <div style="font-size:0.8125rem;font-weight:800;font-family:'JetBrains Mono',monospace;color:{{ $tx->type === 'deposit' ? 'var(--success)' : 'var(--ink)' }};">
                                    {{ $tx->type === 'deposit' ? '+' : '-' }}{{ $currencySymbol }}{{ number_format($tx->amount_minor / 100, 2) }}
                                </div>
                                @if($tx->fee_minor > 0)
                                    <div style="font-size:0.625rem;color:var(--ink-faint);font-family:'JetBrains Mono',monospace;">
                                        Fee: {{ $currencySymbol }}{{ number_format($tx->fee_minor / 100, 2) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</body>
</html>
