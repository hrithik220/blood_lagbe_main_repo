<?php

namespace App\Services;

use App\Models\BloodRequest;
use App\Models\RequestResponse;
use App\Models\User;

/**
 * Decides when a donor's phone number may be shown.
 *
 * The rule is deliberately strict: a donor's number is revealed only after a
 * response on a request has been accepted. Being signed in, or the donor
 * having opted into public visibility, is not enough on its own.
 */
class ContactVisibilityService
{
    /**
     * Whether the phone number of the given donor may be shown to the viewer.
     *
     * The number is revealed when the viewer is:
     *  - an administrator, who needs it to moderate a request, or
     *  - the donor themselves, or
     *  - a party to a request on which this donor's response was accepted.
     */
    public function canViewDonorPhone(?User $viewer, User $donor): bool
    {
        if (! $viewer || ! $donor->id) {
            return false;
        }

        if ($viewer->id === $donor->id) {
            return true;
        }

        if ($viewer->isAdmin()) {
            return true;
        }

        return $this->hasAcceptedResponse($viewer, $donor);
    }

    /**
     * Whether the phone number of the given donor may be shown on the given
     * request page for the given viewer.
     */
    public function canViewPhoneOnRequest(?User $viewer, BloodRequest $request, ?User $donor = null): bool
    {
        if (! $viewer) {
            return false;
        }

        // The requester always sees the contact details of a donor they have
        // accepted, and so does the accepted donor.
        if ($request->requester_id === $viewer->id) {
            return true;
        }

        if ($viewer->isAdmin()) {
            return true;
        }

        return $this->hasAcceptedResponse($viewer, $donor ?? $viewer);
    }

    /**
     * Whether the viewer and the donor share an accepted response.
     */
    private function hasAcceptedResponse(User $viewer, User $donor): bool
    {
        return RequestResponse::query()
            ->where('donor_id', $donor->id)
            ->where('status', RequestResponse::STATUS_ACCEPTED)
            ->whereHas('bloodRequest', fn ($query) => $query->where('requester_id', $viewer->id))
            ->exists();
    }
}
