<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\WithdrawalStatus;
use App\ValueObjects\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use InvalidArgumentException;

class Withdrawal extends Model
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
        'status',
        'provider',
        'provider_reference',
        'idempotency_key',
        'estimated_arrival_at',
        'two_factor_verified_at',
        'ip_address',
        'user_agent',
        'metadata',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => WithdrawalStatus::class,
            'amount_minor' => 'integer',
            'fee_minor' => 'integer',
            'metadata' => 'array',
            'estimated_arrival_at' => 'datetime',
            'two_factor_verified_at' => 'datetime',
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

    public function transitionTo(WithdrawalStatus $newStatus): void
    {
        if (!$this->status->canTransitionTo($newStatus)) {
            throw new InvalidArgumentException(
                "Cannot transition withdrawal {$this->reference} from {$this->status->value} to {$newStatus->value}"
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

    // ─── Scopes ─────────────────────────────────────────────

    public function scopeSucceeded($query)
    {
        return $query->where('status', WithdrawalStatus::Succeeded);
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', [
            WithdrawalStatus::Created,
            WithdrawalStatus::RequiresAction,
            WithdrawalStatus::Processing,
        ]);
    }
}
