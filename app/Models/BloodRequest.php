<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BloodRequest extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'Pending';

    public const STATUS_APPROVED = 'Approved';

    public const STATUS_FULFILLED = 'Fulfilled';

    public const STATUS_CANCELLED = 'Cancelled';

    public const STATUS_EXPIRED = 'Expired';

    /** Statuses that are still open for donors to respond to. */
    public const OPEN_STATUSES = [self::STATUS_PENDING, self::STATUS_APPROVED];

    protected $fillable = [
        'requester_id',
        'patient_name',
        'blood_group',
        'units',
        'hospital',
        'location',
        'district_id',
        'urgency',
        'needed_by',
        'contact_number',
        'notes',
        'status',
        'expires_at',
        'approved_at',
        'fulfilled_at',
        'cancelled_at',
    ];

    protected $casts = [
        'needed_by' => 'date',
        'expires_at' => 'datetime',
        'approved_at' => 'datetime',
        'fulfilled_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(RequestResponse::class);
    }

    public function donationHistories(): HasMany
    {
        return $this->hasMany(DonationHistory::class);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', self::OPEN_STATUSES);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeUrgent(Builder $query): Builder
    {
        return $query->whereIn('urgency', ['Urgent', 'Critical']);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $inner) use ($term) {
            $like = '%'.str_replace('%', '\%', $term).'%';
            $inner->where('patient_name', 'like', $like)
                ->orWhere('hospital', 'like', $like)
                ->orWhere('location', 'like', $like);
        });
    }

    public function isOpen(): bool
    {
        return in_array($this->status, self::OPEN_STATUSES, true);
    }

    public function isFulfilled(): bool
    {
        return $this->status === self::STATUS_FULFILLED;
    }

    public function isUrgent(): bool
    {
        return in_array($this->urgency, ['Urgent', 'Critical'], true);
    }

    /**
     * Human label for the status badge.
     */
    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Pending',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_FULFILLED => 'Fulfilled',
            self::STATUS_CANCELLED => 'Cancelled',
            self::STATUS_EXPIRED => 'Expired',
            default => $this->status,
        };
    }
}
