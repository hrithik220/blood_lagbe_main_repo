<?php

namespace App\Policies;

use App\Models\RequestResponse;
use App\Models\User;

class RequestResponsePolicy
{
    /**
     * Only the requester who owns the underlying request may accept or
     * decline a donor's offer.
     */
    public function accept(User $user, RequestResponse $response): bool
    {
        return $user->isAdmin()
            || $response->bloodRequest?->requester_id === $user->id;
    }

    public function decline(User $user, RequestResponse $response): bool
    {
        return $user->isAdmin()
            || $response->bloodRequest?->requester_id === $user->id;
    }

    /**
     * A donor may withdraw their own offer.
     */
    public function withdraw(User $user, RequestResponse $response): bool
    {
        return $user->isAdmin() || $response->donor_id === $user->id;
    }

    /**
     * A response is visible to the donor who made it, the requester who
     * received it, and administrators.
     */
    public function view(User $user, RequestResponse $response): bool
    {
        return $user->isAdmin()
            || $response->donor_id === $user->id
            || $response->bloodRequest?->requester_id === $user->id;
    }
}
