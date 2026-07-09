<?php

declare(strict_types=1);

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\KycTier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'full_name',
        'name',
        'email',
        'password',
        'google_id',
        'avatar',
        'profile_image',
        'phone',
        'country',
        'currency',
        // SECURITY: role, status, wallet_balance, two_factor_secret removed from fillable
        // to prevent privilege escalation via mass assignment
    ];

    /**
     * The attributes that should be guarded from mass assignment.
     *
     * @var list<string>
     */
    protected $guarded = [
        'role',
        'status',
        'wallet_balance',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ─── Wallet & Payment Relationships ─────────────────────

    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class);
    }

    public function paymentMethods(): HasMany
    {
        return $this->hasMany(PaymentMethod::class);
    }

    public function deposits(): HasMany
    {
        return $this->hasMany(Deposit::class);
    }

    public function withdrawals(): HasMany
    {
        return $this->hasMany(Withdrawal::class);
    }

    public function kycChecks(): HasMany
    {
        return $this->hasMany(KycCheck::class);
    }

    public function depositLimit(): HasOne
    {
        return $this->hasOne(DepositLimit::class);
    }

    public function deviceTrusts(): HasMany
    {
        return $this->hasMany(DeviceTrust::class);
    }

    // ─── KYC Tier Accessor ──────────────────────────────────

    /**
     * Get the user's highest approved KYC tier.
     */
    public function kycTier(): KycTier
    {
        $highestApproved = $this->kycChecks()
            ->where('status', 'approved')
            ->get()
            ->sortByDesc(fn (KycCheck $check) => $check->tier->level())
            ->first();

        return $highestApproved?->tier ?? KycTier::Unverified;
    }

    /**
     * Get the user's default payment method.
     */
    public function defaultPaymentMethod(): ?PaymentMethod
    {
        return $this->paymentMethods()
            ->where('is_default', true)
            ->active()
            ->first();
    }
}
