<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\KycTier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KycCheck extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tier',
        'provider',
        'status',
        'document_type',
        'rejection_reason',
        'verified_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'tier' => KycTier::class,
            'verified_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }
}
