<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;

/**
 * Decides whether a donor may donate, based on how long it has been since
 * their last donation.
 *
 * All logic lives here so the dashboard, the search results and the request
 * matching pipeline always agree on a donor's eligibility.
 */
class EligibilityService
{
    /**
     * The configured minimum gap between two donations, in days.
     */
    public function gapDays(): int
    {
        return (int) config('bloodlagbe.donation_gap_days', 120);
    }

    /**
     * Days elapsed since the donor's last donation.
     *
     * A donor who has never donated is treated as eligible and returns null
     * for the day count, since there is nothing to count from.
     */
    public function daysSinceLastDonation(?User $donor): ?int
    {
        if (! $donor || ! $donor->last_donation_date) {
            return null;
        }

        return (int) Carbon::parse($donor->last_donation_date)->startOfDay()
            ->diffInDays(Carbon::now()->startOfDay());
    }

    /**
     * Whether the donor has waited long enough to donate again.
     */
    public function isEligible(?User $donor): bool
    {
        $days = $this->daysSinceLastDonation($donor);

        if ($days === null) {
            return true;
        }

        return $days >= $this->gapDays();
    }

    /**
     * The number of days remaining before the donor becomes eligible.
     * Returns 0 when the donor is already eligible.
     */
    public function daysUntilEligible(?User $donor): int
    {
        $days = $this->daysSinceLastDonation($donor);

        if ($days === null) {
            return 0;
        }

        return max(0, $this->gapDays() - $days);
    }

    /**
     * The date on which the donor becomes eligible again.
     */
    public function nextEligibleDate(?User $donor): ?Carbon
    {
        if (! $donor || ! $donor->last_donation_date) {
            return null;
        }

        return Carbon::parse($donor->last_donation_date)->startOfDay()
            ->addDays($this->gapDays());
    }

    /**
     * A label describing the donor's eligibility, suitable for a badge.
     */
    public function label(?User $donor): string
    {
        if ($this->isEligible($donor)) {
            return 'Eligible to Donate';
        }

        return 'Not Eligible';
    }

    /**
     * A countdown string such as "45 days left" or "Eligible now".
     */
    public function countdown(?User $donor): string
    {
        $remaining = $this->daysUntilEligible($donor);

        if ($remaining === 0) {
            return 'Eligible now';
        }

        return $remaining.' '.($remaining === 1 ? 'day' : 'days').' left';
    }
}
