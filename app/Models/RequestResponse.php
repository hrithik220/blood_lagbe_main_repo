<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestResponse extends Model
{
    use HasFactory;

    /** The donor has offered to donate and is awaiting the requester's decision. */
    public const STATUS_OFFERED = 'offered';

    /** The requester accepted; contact details are now visible to both sides. */
    public const STATUS_ACCEPTED = 'accepted';

    /** The requester declined this donor's offer. */
    public const STATUS_DECLINED = 'declined';

    /** The donor withdrew their offer. */
    public const STATUS_WITHDRAWN = 'withdrawn';

    protected $fillable = [
        'blood_request_id',
        'donor_id',
        'status',
        'message',
        'responded_at',
        'accepted_at',
        'declined_at',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
        'accepted_at' => 'datetime',
        'declined_at' => 'datetime',
    ];

    public function bloodRequest(): BelongsTo
    {
        return $this->belongsTo(BloodRequest::class);
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    public function isAccepted(): bool
    {
        return $this->status === self::STATUS_ACCEPTED;
    }
}
