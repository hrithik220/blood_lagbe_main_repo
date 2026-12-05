<?php

namespace App\Policies;

use App\Models\BloodRequest;
use App\Models\User;

class BloodRequestPolicy
{
    /**
     * Anyone may browse the public request list.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Public requests are readable by anyone; the contact number is only
     * revealed by the view itself, never by the policy.
     */
    public function view(?User $user, BloodRequest $bloodRequest): bool
    {
        return true;
    }

    /**
     * Any signed-in, non-banned user may create a request.
     */
    public function create(User $user): bool
    {
        return ! $user->isBanned();
    }

    /**
     * The requester owns their requests; admins may moderate any request.
     */
    public function update(User $user, BloodRequest $bloodRequest): bool
    {
        return $user->isAdmin() || $bloodRequest->requester_id === $user->id;
    }

    public function delete(User $user, BloodRequest $bloodRequest): bool
    {
        return $user->isAdmin();
    }

    /**
     * Only the owner (or an admin) may approve, fulfil or cancel a request.
     */
    public function approve(User $user, BloodRequest $bloodRequest): bool
    {
        return $user->isAdmin() || $bloodRequest->requester_id === $user->id;
    }

    public function fulfil(User $user, BloodRequest $bloodRequest): bool
    {
        return $user->isAdmin() || $bloodRequest->requester_id === $user->id;
    }

    public function cancel(User $user, BloodRequest $bloodRequest): bool
    {
        return $user->isAdmin() || $bloodRequest->requester_id === $user->id;
    }

    /**
     * A donor may respond to an open request that is not their own.
     */
    public function respond(User $user, BloodRequest $bloodRequest): bool
    {
        return $user->isDonor()
            && ! $user->isBanned()
            && $bloodRequest->isOpen()
            && $bloodRequest->requester_id !== $user->id;
    }

    /**
     * The requester decides whether to accept a donor's offer.
     */
    public function acceptResponse(User $user, BloodRequest $bloodRequest): bool
    {
        return $user->isAdmin() || $bloodRequest->requester_id === $user->id;
    }

    /**
     * Only an admin may moderate requests that are not their own.
     */
    public function moderate(User $user, BloodRequest $bloodRequest): bool
    {
        return $user->isAdmin();
    }
}
