<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\DepositStatus;
use App\Enums\WithdrawalStatus;
use App\Models\Deposit;
use App\Models\Withdrawal;
use InvalidArgumentException;

/**
 * Enforces valid state transitions for deposits and withdrawals.
 * Logs every transition to the audit trail.
 */
class PaymentStateMachine
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
    ) {}

    /**
     * Transition a deposit to a new status.
     *
     * @throws InvalidArgumentException if the transition is not allowed
     */
    public function transitionDeposit(
        Deposit $deposit,
        DepositStatus $newStatus,
        ?array $metadata = null,
        ?int $actorId = null,
    ): Deposit {
        $oldStatus = $deposit->status;

        if (!$oldStatus->canTransitionTo($newStatus)) {
            throw new InvalidArgumentException(
                "Invalid deposit transition: {$oldStatus->value} → {$newStatus->value} "
                . "(ref: {$deposit->reference})"
            );
        }

        // If already in the target status, this is idempotent — no-op
        if ($oldStatus === $newStatus) {
            return $deposit;
        }

        $deposit->status = $newStatus;

        if ($newStatus->isFinal()) {
            $deposit->completed_at = now();
        }

        $deposit->save();

        // Append to immutable audit trail
        $this->auditLogger->logStatusChange(
            type: 'deposit',
            id: $deposit->id,
            oldStatus: $oldStatus->value,
            newStatus: $newStatus->value,
            metadata: $metadata,
            actorId: $actorId,
        );

        return $deposit;
    }

    /**
     * Transition a withdrawal to a new status.
     *
     * @throws InvalidArgumentException if the transition is not allowed
     */
    public function transitionWithdrawal(
        Withdrawal $withdrawal,
        WithdrawalStatus $newStatus,
        ?array $metadata = null,
        ?int $actorId = null,
    ): Withdrawal {
        $oldStatus = $withdrawal->status;

        if (!$oldStatus->canTransitionTo($newStatus)) {
            throw new InvalidArgumentException(
                "Invalid withdrawal transition: {$oldStatus->value} → {$newStatus->value} "
                . "(ref: {$withdrawal->reference})"
            );
        }

        if ($oldStatus === $newStatus) {
            return $withdrawal;
        }

        $withdrawal->status = $newStatus;

        if ($newStatus->isFinal()) {
            $withdrawal->completed_at = now();
        }

        $withdrawal->save();

        $this->auditLogger->logStatusChange(
            type: 'withdrawal',
            id: $withdrawal->id,
            oldStatus: $oldStatus->value,
            newStatus: $newStatus->value,
            metadata: $metadata,
            actorId: $actorId,
        );

        return $withdrawal;
    }
}
