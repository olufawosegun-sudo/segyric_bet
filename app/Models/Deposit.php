<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\DepositStatus;
use App\ValueObjects\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use InvalidArgumentException;

class Deposit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'wallet_id',
        'payment_method_id',
        'reference',
        'amount_minor',
        'currency',
        'fee_minor',
        'bonus_minor',
        'status',
        'provider',
        'provider_reference',
        'idempotency_key',
        'promo_code',
        'requires_action_url',
        'ip_address',
        'user_agent',
        'metadata',
        'expires_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => DepositStatus::class,
            'amount_minor' => 'integer',
            'fee_minor' => 'integer',
            'bonus_minor' => 'integer',
            'metadata' => 'array',
            'expires_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    // ─── Relationships ──────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    // ─── State Machine ──────────────────────────────────────

    /**
     * Transition to a new status. Throws if the transition is invalid.
     */
    public function transitionTo(DepositStatus $newStatus): void
    {
        if (!$this->status->canTransitionTo($newStatus)) {
            throw new InvalidArgumentException(
                "Cannot transition deposit {$this->reference} from {$this->status->value} to {$newStatus->value}"
            );
        }

        $this->status = $newStatus;

        if ($newStatus->isFinal()) {
            $this->completed_at = now();
        }

        $this->save();
    }

    // ─── Money Accessors ────────────────────────────────────

    public function amountAsMoney(): Money
    {
        return Money::fromMinorUnits($this->amount_minor, $this->currency);
    }

    public function feeAsMoney(): Money
    {
        return Money::fromMinorUnits($this->fee_minor, $this->currency);
    }

    public function netAmountAsMoney(): Money
    {
        return $this->amountAsMoney()->subtract($this->feeAsMoney());
    }

    // ─── Queries ────────────────────────────────────────────

    public function scopeSucceeded($query)
    {
        return $query->where('status', DepositStatus::Succeeded);
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', [
            DepositStatus::Created,
            DepositStatus::RequiresAction,
            DepositStatus::Processing,
        ]);
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }
}
