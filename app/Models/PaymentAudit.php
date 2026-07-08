<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Read-only model for the append-only payment_audits table.
 * No UPDATE, no DELETE operations allowed.
 */
class PaymentAudit extends Model
{
    public $timestamps = false;

    protected $table = 'payment_audits';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'provider_payload' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /**
     * Prevent any updates on this model.
     */
    public function save(array $options = []): bool
    {
        if ($this->exists) {
            throw new \RuntimeException('PaymentAudit records are immutable. Updates are not permitted.');
        }

        return parent::save($options);
    }

    /**
     * Prevent deletion.
     */
    public function delete(): ?bool
    {
        throw new \RuntimeException('PaymentAudit records cannot be deleted.');
    }

    // ─── Scopes ─────────────────────────────────────────────

    public function scopeForDeposit($query, int $depositId)
    {
        return $query->where('auditable_type', 'deposit')
            ->where('auditable_id', $depositId)
            ->orderBy('created_at');
    }

    public function scopeForWithdrawal($query, int $withdrawalId)
    {
        return $query->where('auditable_type', 'withdrawal')
            ->where('auditable_id', $withdrawalId)
            ->orderBy('created_at');
    }
}
