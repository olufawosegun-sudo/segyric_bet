<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PaymentMethodType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentMethod extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'type',
        'provider',
        'token',
        'last_four',
        'brand',
        'bank_name',
        'is_default',
        'display_name',
        'expires_at',
        'metadata',
        'region',
        'disabled_reason',
    ];

    protected function casts(): array
    {
        return [
            'type' => PaymentMethodType::class,
            'is_default' => 'boolean',
            'expires_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    // ─── Relationships ──────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ─── Scopes ─────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->whereNull('disabled_reason')
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    public function scopeExpiringSoon($query, int $days = 60)
    {
        return $query->whereNotNull('expires_at')
            ->where('expires_at', '<=', now()->addDays($days))
            ->where('expires_at', '>', now());
    }

    public function scopeOfType($query, PaymentMethodType $type)
    {
        return $query->where('type', $type->value);
    }

    // ─── Accessors ──────────────────────────────────────────

    public function getDisplayLabelAttribute(): string
    {
        if ($this->display_name) {
            return $this->display_name;
        }

        if ($this->last_four) {
            $prefix = $this->brand ? ucfirst($this->brand) : $this->type->label();
            return "{$prefix} •••• {$this->last_four}";
        }

        if ($this->bank_name) {
            return $this->bank_name;
        }

        return $this->type->label();
    }

    public function isExpiringSoon(int $days = 60): bool
    {
        if (!$this->expires_at) {
            return false;
        }

        return $this->expires_at->isBetween(now(), now()->addDays($days));
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function isDisabled(): bool
    {
        return $this->disabled_reason !== null;
    }
}
