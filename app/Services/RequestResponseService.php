<?php

namespace App\Services;

use App\Models\BloodRequest;
use App\Models\DonationHistory;
use App\Models\RequestResponse;
use App\Models\User;
use App\Notifications\DonorOfferedNotification;
use App\Notifications\RequestFulfilledNotification;
use App\Notifications\RequestResponseAcceptedNotification;
use Illuminate\Support\Facades\DB;

/**
 * Handles the donor response flow: offering, accepting, declining and
 * fulfilling a blood request.
 *
 * Keeping this in one service means the contact rules are enforced in a
 * single place rather than being repeated across the controllers.
 */
class RequestResponseService
{
    /**
     * A donor offers to help with a request.
     */
    public function offer(BloodRequest $request, User $donor, ?string $message = null): RequestResponse
    {
        $response = RequestResponse::updateOrCreate(
            [
                'blood_request_id' => $request->id,
                'donor_id' => $donor->id,
            ],
            [
                'status' => RequestResponse::STATUS_OFFERED,
                'message' => $message,
                'responded_at' => now(),
                'accepted_at' => null,
                'declined_at' => null,
            ]
        );

        $request->requester?->notify(new DonorOfferedNotification($response));

        return $response;
    }

    /**
     * The requester accepts a donor's offer, which reveals the contact
     * details on both sides.
     */
    public function accept(RequestResponse $response): RequestResponse
    {
        $response->update([
            'status' => RequestResponse::STATUS_ACCEPTED,
            'accepted_at' => now(),
        ]);

        $response->donor?->notify(new RequestResponseAcceptedNotification($response));

        return $response;
    }

    /**
     * The requester declines a donor's offer.
     */
    public function decline(RequestResponse $response): RequestResponse
    {
        $response->update([
            'status' => RequestResponse::STATUS_DECLINED,
            'declined_at' => now(),
        ]);

        return $response;
    }

    /**
     * A donor withdraws their own offer.
     */
    public function withdraw(RequestResponse $response): RequestResponse
    {
        $response->update([
            'status' => RequestResponse::STATUS_WITHDRAWN,
        ]);

        return $response;
    }

    /**
     * Mark a request as fulfilled.
     *
     * The donation is written to the donor's history and the donor's last
     * donation date is updated, so their eligibility is recalculated
     * automatically.
     */
    public function fulfil(BloodRequest $request, ?User $donor = null): BloodRequest
    {
        DB::transaction(function () use ($request, $donor) {
            $donor ??= $request->responses()
                ->where('status', RequestResponse::STATUS_ACCEPTED)
                ->first()?->donor;

            if ($donor) {
                DonationHistory::create([
                    'donor_id' => $donor->id,
                    'blood_request_id' => $request->id,
                    'donated_at' => now()->toDateString(),
                    'units' => $request->units,
                    'hospital' => $request->hospital,
                ]);

                // The donor is no longer eligible until the gap has passed.
                $donor->update([
                    'last_donation_date' => now()->toDateString(),
                ]);
            }

            $request->update([
                'status' => BloodRequest::STATUS_FULFILLED,
                'fulfilled_at' => now(),
            ]);
        });

        $request->requester?->notify(new RequestFulfilledNotification($request));

        return $request;
    }

    /**
     * Approve a request, which moves it from Pending to Approved.
     */
    public function approve(BloodRequest $request): BloodRequest
    {
        $request->update([
            'status' => BloodRequest::STATUS_APPROVED,
            'approved_at' => now(),
        ]);

        return $request;
    }

    /**
     * Cancel a request.
     */
    public function cancel(BloodRequest $request): BloodRequest
    {
        $request->update([
            'status' => BloodRequest::STATUS_CANCELLED,
            'cancelled_at' => now(),
        ]);

        return $request;
    }
}
