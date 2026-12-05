<?php

namespace App\Notifications;

use App\Models\RequestResponse;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Sent to a requester when a donor offers to help.
 */
class DonorOfferedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public RequestResponse $response,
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
        $request = $this->response->bloodRequest;
        $donor = $this->response->donor;

        return [
            'type' => 'donor_offered',
            'title' => 'A donor has offered to help',
            'message' => trim(sprintf(
                '%s (%s) has offered to donate %s to %s.',
                $donor?->name ?? 'A donor',
                $donor?->blood_group ?? 'unknown group',
                $request->units.' unit'.($request->units > 1 ? 's' : ''),
                $request->patient_name
            )),
            'blood_request_id' => $request->id,
            'response_id' => $this->response->id,
            'url' => route('requests.show', $request),
            'icon' => 'heart-handshake',
        ];
    }
}
