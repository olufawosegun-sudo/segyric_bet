<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Append-only audit logger for the payment_audits table.
 *
 * Uses raw DB::table() to bypass Eloquent and enforce immutability.
 * Every state transition, webhook, and financial operation is logged.
 */
class AuditLogger
{
    public function log(
        string $auditableType,
        int $auditableId,
        string $event,
        ?string $oldStatus = null,
        ?string $newStatus = null,
        ?array $providerPayload = null,
        ?string $ipAddress = null,
        ?string $userAgent = null,
        ?int $actorId = null,
    ): void {
        DB::table('payment_audits')->insert([
            'auditable_type' => $auditableType,
            'auditable_id' => $auditableId,
            'event' => $event,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'provider_payload' => $providerPayload ? json_encode($providerPayload) : null,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent ? mb_substr($userAgent, 0, 500) : null,
            'actor_id' => $actorId,
            'created_at' => now(),
        ]);
    }

    public function logStatusChange(
        string $type,
        int $id,
        string $oldStatus,
        string $newStatus,
        ?array $metadata = null,
        ?int $actorId = null,
    ): void {
        $this->log(
            auditableType: $type,
            auditableId: $id,
            event: 'status_changed',
            oldStatus: $oldStatus,
            newStatus: $newStatus,
            providerPayload: $metadata,
            ipAddress: request()->ip(),
            userAgent: request()->userAgent(),
            actorId: $actorId,
        );
    }

    public function logCreated(string $type, int $id, ?int $actorId = null, ?array $metadata = null): void
    {
        $this->log(
            auditableType: $type,
            auditableId: $id,
            event: 'created',
            newStatus: 'created',
            providerPayload: $metadata,
            ipAddress: request()->ip(),
            userAgent: request()->userAgent(),
            actorId: $actorId,
        );
    }

    public function logWebhook(string $type, int $id, string $newStatus, array $payload): void
    {
        $this->log(
            auditableType: $type,
            auditableId: $id,
            event: 'webhook_received',
            newStatus: $newStatus,
            providerPayload: $payload,
        );
    }
}
