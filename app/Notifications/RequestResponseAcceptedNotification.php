<?php

namespace App\Notifications;

use App\Models\RequestResponse;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Sent to a donor when the requester accepts their offer.
 */
class RequestResponseAcceptedNotification extends Notification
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

        return [
            'type' => 'response_accepted',
            'title' => 'Your offer was accepted',
            'message' => sprintf(
                'Your offer to donate %s to %s was accepted. The contact details are now visible.',
                $request->blood_group,
                $request->patient_name
            ),
            'blood_request_id' => $request->id,
            'response_id' => $this->response->id,
            'url' => route('requests.show', $request),
            'icon' => 'check-circle',
        ];
    }
}
