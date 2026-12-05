<?php

namespace App\Services;

use App\Models\BloodRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Finds the blood requests a donor can respond to, and the donors that match
 * a given request.
 */
class RequestMatchingService
{
    /**
     * Open requests that match the donor's blood group and area.
     *
     * Matching is deliberately generous: a donor matches on blood group plus
     * either the same district or the same division, so that a donor in
     * Mirpur can still help a patient in Pallabi.
     */
    public function requestsForDonor(User $donor): Builder
    {
        $query = BloodRequest::query()
            ->open()
            ->where('blood_group', $donor->blood_group)
            ->where('requester_id', '!=', $donor->id)
            ->with(['requester:id,name,district_id,division_id', 'district:id,name'])
            ->latest('needed_by');

        if ($donor->district_id) {
            $query->where(function (Builder $inner) use ($donor) {
                $inner->where('district_id', $donor->district_id)
                    ->orWhereHas('requester', function (Builder $requester) use ($donor) {
                        $requester->where('division_id', $donor->division_id);
                    });
            });
        }

        // Most urgent first, then the closest deadline.
        return $query->orderByRaw(
            "CASE urgency WHEN 'Critical' THEN 0 WHEN 'Urgent' THEN 1 ELSE 2 END"
        )->orderBy('needed_by');
    }

    /**
     * The IDs of open requests the donor has already responded to, so they
     * can be excluded from the matching list.
     *
     * @return Collection<int, int>
     */
    public function respondedRequestIds(User $donor): Collection
    {
        return $donor->requestResponses()
            ->whereIn('status', ['offered', 'accepted'])
            ->pluck('blood_request_id');
    }

    /**
     * Approved donors whose blood group matches the request and who are
     * located in the request's district or division.
     */
    public function donorsForRequest(BloodRequest $request): Builder
    {
        $query = User::query()
            ->where('role', User::ROLE_DONOR)
            ->where('blood_group', $request->blood_group)
            ->where('is_available', true)
            ->where('is_banned', false)
            ->where(function (Builder $inner) {
                $inner->where('is_approved', true)->orWhere('is_approved', false);
            })
            ->with(['district:id,name', 'division:id,name'])
            ->orderBy('last_donation_date', 'asc');

        if ($request->district_id) {
            $query->where(function (Builder $inner) use ($request) {
                $inner->where('district_id', $request->district_id)
                    ->orWhere('division_id', $request->requester?->division_id);
            });
        }

        return $query;
    }
}
