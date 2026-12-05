<?php

namespace App\Enums;

/**
 * The roles a user account can hold. Kept as an enum-like class so the
 * role strings are defined in exactly one place.
 */
class Role
{
    public const USER = 'user';

    public const DONOR = 'donor';

    public const ADMIN = 'admin';

    public const ALL = [self::USER, self::DONOR, self::ADMIN];

    public static function label(string $role): string
    {
        return match ($role) {
            self::USER => 'Requester',
            self::DONOR => 'Donor',
            self::ADMIN => 'Administrator',
            default => ucfirst($role),
        };
    }
}
