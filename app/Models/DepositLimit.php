<?php

declare(strict_types=1);

namespace App\Models;

use App\ValueObjects\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DepositLimit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'daily_limit_minor',
        'weekly_limit_minor',
        'monthly_limit_minor',
        'daily_used_minor',
        'weekly_used_minor',
        'monthly_used_minor',
        'resets_daily_at',
        'resets_weekly_at',
        'resets_monthly_at',
    ];

    protected function casts(): array
    {
        return [
            'daily_limit_minor' => 'integer',
            'weekly_limit_minor' => 'integer',
            'monthly_limit_minor' => 'integer',
            'daily_used_minor' => 'integer',
            'weekly_used_minor' => 'integer',
            'monthly_used_minor' => 'integer',
            'resets_daily_at' => 'datetime',
            'resets_weekly_at' => 'datetime',
            'resets_monthly_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if a deposit of the given amount would exceed any limit.
     * Resets expired counters before checking.
     */
    public function wouldExceed(int $amountMinor): bool
    {
        $this->resetExpiredCounters();

        return ($this->daily_used_minor + $amountMinor) > $this->daily_limit_minor
            || ($this->weekly_used_minor + $amountMinor) > $this->weekly_limit_minor
            || ($this->monthly_used_minor + $amountMinor) > $this->monthly_limit_minor;
    }

    /**
     * Record a deposit amount against all limit periods.
     */
    public function recordDeposit(int $amountMinor): void
    {
        $this->resetExpiredCounters();

        $this->increment('daily_used_minor', $amountMinor);
        $this->increment('weekly_used_minor', $amountMinor);
        $this->increment('monthly_used_minor', $amountMinor);
    }

    /**
     * Get remaining daily allowance in minor units.
     */
    public function dailyRemaining(): int
    {
        $this->resetExpiredCounters();
        return max(0, $this->daily_limit_minor - $this->daily_used_minor);
    }

    public function weeklyRemaining(): int
    {
        $this->resetExpiredCounters();
        return max(0, $this->weekly_limit_minor - $this->weekly_used_minor);
    }

    public function monthlyRemaining(): int
    {
        $this->resetExpiredCounters();
        return max(0, $this->monthly_limit_minor - $this->monthly_used_minor);
    }

    /**
     * Progress as percentage (0–100) for the most restrictive active period.
     */
    public function progressPercent(): float
    {
        $dailyPercent = $this->daily_limit_minor > 0
            ? ($this->daily_used_minor / $this->daily_limit_minor) * 100
            : 0;
        $weeklyPercent = $this->weekly_limit_minor > 0
            ? ($this->weekly_used_minor / $this->weekly_limit_minor) * 100
            : 0;
        $monthlyPercent = $this->monthly_limit_minor > 0
            ? ($this->monthly_used_minor / $this->monthly_limit_minor) * 100
            : 0;

        return max($dailyPercent, $weeklyPercent, $monthlyPercent);
    }

    private function resetExpiredCounters(): void
    {
        $now = now();

        if ($this->resets_daily_at && $this->resets_daily_at->isPast()) {
            $this->daily_used_minor = 0;
            $this->resets_daily_at = $now->copy()->addDay()->startOfDay();
        }

        if ($this->resets_weekly_at && $this->resets_weekly_at->isPast()) {
            $this->weekly_used_minor = 0;
            $this->resets_weekly_at = $now->copy()->addWeek()->startOfWeek();
        }

        if ($this->resets_monthly_at && $this->resets_monthly_at->isPast()) {
            $this->monthly_used_minor = 0;
            $this->resets_monthly_at = $now->copy()->addMonth()->startOfMonth();
        }

        if ($this->isDirty()) {
            $this->save();
        }
    }
}
