<?php

declare(strict_types=1);

namespace App\Enums;

enum DepositStatus: string
{
    case Created = 'created';
    case RequiresAction = 'requires_action';
    case Processing = 'processing';
    case Succeeded = 'succeeded';
    case Failed = 'failed';
    case Expired = 'expired';
    case RequiresKyc = 'requires_kyc';

    /**
     * Returns the set of statuses this status may transition to.
     *
     * @return list<self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Created => [self::RequiresAction, self::Processing, self::Failed],
            self::RequiresAction => [self::Processing, self::Failed, self::Expired],
            self::Processing => [self::Succeeded, self::Failed, self::RequiresKyc],
            self::RequiresKyc => [self::Processing, self::Failed],
            self::Succeeded, self::Failed, self::Expired => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }

    public function isFinal(): bool
    {
        return match ($this) {
            self::Succeeded, self::Failed, self::Expired => true,
            default => false,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Created => 'Created',
            self::RequiresAction => 'Action Required',
            self::Processing => 'Processing',
            self::Succeeded => 'Succeeded',
            self::Failed => 'Failed',
            self::Expired => 'Expired',
            self::RequiresKyc => 'KYC Required',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Created => 'mist',
            self::RequiresAction => 'brand',
            self::Processing => 'warning',
            self::Succeeded => 'success',
            self::Failed => 'danger',
            self::Expired => 'mist',
            self::RequiresKyc => 'info',
        };
    }
}
