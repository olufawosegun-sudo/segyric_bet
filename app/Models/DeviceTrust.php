<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceTrust extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'device_fingerprint',
        'ip_address',
        'user_agent',
        'location',
        'trusted_until',
        'last_used_at',
        'is_revoked',
    ];

    protected function casts(): array
    {
        return [
            'trusted_until' => 'datetime',
            'last_used_at' => 'datetime',
            'is_revoked' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isTrusted(): bool
    {
        return !$this->is_revoked && $this->trusted_until->isFuture();
    }

    public function scopeActive($query)
    {
        return $query->where('is_revoked', false)
            ->where('trusted_until', '>', now());
    }
}
