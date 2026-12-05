<?php

namespace App\Notifications;

use App\Models\BloodRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Sent to a requester when their request is marked as fulfilled.
 */
class RequestFulfilledNotification extends Notification
{
    use Queueable;

    public function __construct(
        public BloodRequest $bloodRequest,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'request_fulfilled',
            'title' => 'Request fulfilled',
            'message' => sprintf(
                'The request for %s blood for %s at %s has been fulfilled.',
                $this->bloodRequest->blood_group,
                $this->bloodRequest->patient_name,
                $this->bloodRequest->hospital
            ),
            'blood_request_id' => $this->bloodRequest->id,
            'url' => route('requests.show', $this->bloodRequest),
            'icon' => 'award',
        ];
    }
}
