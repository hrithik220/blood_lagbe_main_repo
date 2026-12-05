<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Only admins may list and manage users.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, User $model): bool
    {
        return $user->isAdmin() || $user->id === $model->id;
    }

    public function update(User $user, User $model): bool
    {
        return $user->isAdmin();
    }

    /**
     * An admin may ban or unban an account, but never their own.
     */
    public function ban(User $user, User $model): bool
    {
        return $user->isAdmin() && $user->id !== $model->id;
    }

    public function unban(User $user, User $model): bool
    {
        return $user->isAdmin() && $user->id !== $model->id;
    }

    /**
     * Admins may approve or revoke donor registrations.
     */
    public function approve(User $user, User $model): bool
    {
        return $user->isAdmin() && $model->isDonor();
    }

    public function revokeApproval(User $user, User $model): bool
    {
        return $user->isAdmin() && $model->isDonor();
    }

    public function delete(User $user, User $model): bool
    {
        return $user->isAdmin() && $user->id !== $model->id;
    }
}
