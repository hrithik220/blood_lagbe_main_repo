<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_USER = 'user';

    public const ROLE_DONOR = 'donor';

    public const ROLE_ADMIN = 'admin';

    public const ROLES = [self::ROLE_USER, self::ROLE_DONOR, self::ROLE_ADMIN];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'blood_group',
        'division_id',
        'district_id',
        'upazila_id',
        'phone',
        'last_donation_date',
        'is_available',
        'phone_visible',
        'is_approved',
        'address',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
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
            'last_donation_date' => 'date',
            'is_available' => 'boolean',
            'phone_visible' => 'boolean',
            'is_approved' => 'boolean',
            'is_banned' => 'boolean',
            'banned_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function upazila(): BelongsTo
    {
        return $this->belongsTo(Upazila::class);
    }

    public function bloodRequests(): HasMany
    {
        return $this->hasMany(BloodRequest::class, 'requester_id');
    }

    public function requestResponses(): HasMany
    {
        return $this->hasMany(RequestResponse::class, 'donor_id');
    }

    public function donationHistories(): HasMany
    {
        return $this->hasMany(DonationHistory::class, 'donor_id');
    }

    /**
     * A donor is a user whose role is "donor" and who has completed a profile.
     */
    public function isDonor(): bool
    {
        return $this->role === self::ROLE_DONOR;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Admins can act on anything a user or donor can do, plus moderation.
     */
    public function isUser(): bool
    {
        return $this->role === self::ROLE_USER || $this->isAdmin();
    }

    /**
     * A donor profile is complete once the essentials for matching a request
     * have been filled in.
     */
    public function hasDonorProfile(): bool
    {
        return $this->blood_group !== null
            && $this->district_id !== null
            && $this->phone !== null;
    }

    public function isBanned(): bool
    {
        return (bool) $this->is_banned;
    }
}
