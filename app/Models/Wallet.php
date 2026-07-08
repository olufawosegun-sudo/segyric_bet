<?php

declare(strict_types=1);

namespace App\Models;

use App\ValueObjects\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'balance',
        'bonus_balance',
        'currency',
        'locked_at',
    ];

    protected function casts(): array
    {
        return [
            'balance' => 'integer',
            'bonus_balance' => 'integer',
            'locked_at' => 'datetime',
        ];
    }

    // ─── Relationships ──────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deposits(): HasMany
    {
        return $this->hasMany(Deposit::class);
    }

    public function withdrawals(): HasMany
    {
        return $this->hasMany(Withdrawal::class);
    }

    // ─── Money Accessors ────────────────────────────────────

    public function balanceAsMoney(): Money
    {
        return Money::fromMinorUnits($this->balance, $this->currency);
    }

    public function bonusBalanceAsMoney(): Money
    {
        return Money::fromMinorUnits($this->bonus_balance, $this->currency);
    }

    public function totalBalanceAsMoney(): Money
    {
        return $this->balanceAsMoney()->add($this->bonusBalanceAsMoney());
    }

    /**
     * Available balance = balance minus any pending withdrawal amounts.
     */
    public function availableBalanceAsMoney(): Money
    {
        $pendingWithdrawals = $this->withdrawals()
            ->whereIn('status', ['created', 'requires_action', 'processing'])
            ->sum('amount_minor');

        $available = $this->balance - (int) $pendingWithdrawals;

        return Money::fromMinorUnits(max(0, $available), $this->currency);
    }

    // ─── Operations ─────────────────────────────────────────

    public function isLocked(): bool
    {
        return $this->locked_at !== null;
    }
}
