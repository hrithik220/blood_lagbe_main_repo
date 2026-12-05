<?php

namespace App\Services;

use App\Models\BloodRequest;
use App\Models\District;
use App\Models\User;

/**
 * Aggregates the headline numbers shown on the landing page and in the
 * admin dashboard.
 */
class StatsService
{
    /**
     * The counters shown on the landing page.
     *
     * @return array<string, int>
     */
    public function landingStats(): array
    {
        return [
            'donors' => User::where('role', User::ROLE_DONOR)->count(),
            'requests' => BloodRequest::count(),
            'fulfilled' => BloodRequest::where('status', BloodRequest::STATUS_FULFILLED)->count(),
            'districts' => District::count(),
        ];
    }

    /**
     * The number of donors per blood group, for the admin chart.
     *
     * @return array<string, int>
     */
    public function donorsByBloodGroup(): array
    {
        $counts = User::where('role', User::ROLE_DONOR)
            ->whereNotNull('blood_group')
            ->selectRaw('blood_group, COUNT(*) as total')
            ->groupBy('blood_group')
            ->pluck('total', 'blood_group')
            ->all();

        // Return every group, so the chart always has a stable shape.
        $result = [];

        foreach (config('bloodlagbe.blood_groups') as $group) {
            $result[$group] = (int) ($counts[$group] ?? 0);
        }

        return $result;
    }

    /**
     * The number of requests per blood group, for the admin chart.
     *
     * @return array<string, int>
     */
    public function requestsByBloodGroup(): array
    {
        $counts = BloodRequest::selectRaw('blood_group, COUNT(*) as total')
            ->groupBy('blood_group')
            ->pluck('total', 'blood_group')
            ->all();

        $result = [];

        foreach (config('bloodlagbe.blood_groups') as $group) {
            $result[$group] = (int) ($counts[$group] ?? 0);
        }

        return $result;
    }

    /**
     * The number of requests per status, for the admin dashboard.
     *
     * @return array<string, int>
     */
    public function requestsByStatus(): array
    {
        $counts = BloodRequest::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $result = [];

        foreach (config('bloodlagbe.statuses') as $status) {
            $result[$status] = (int) ($counts[$status] ?? 0);
        }

        return $result;
    }
}
