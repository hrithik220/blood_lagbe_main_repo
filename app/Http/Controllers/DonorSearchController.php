<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Division;
use App\Models\Upazila;
use App\Models\User;
use App\Services\ContactVisibilityService;
use App\Services\EligibilityService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class DonorSearchController extends Controller
{
    public function __construct(
        private readonly EligibilityService $eligibility,
        private readonly ContactVisibilityService $contacts,
    ) {}

    /**
     * Search the donor directory.
     *
     * Guests may browse, but contact numbers stay hidden until the donor
     * has opted in and the viewer has been accepted for a request.
     */
    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        $donors = User::query()
            ->where('role', User::ROLE_DONOR)
            ->where('is_banned', false)
            ->when(config('bloodlagbe.require_admin_approval', false),
                fn (Builder $query) => $query->where('is_approved', true))
            ->when($filters['blood_group'], fn (Builder $query) => $query->where('blood_group', $filters['blood_group']))
            ->when($filters['division_id'], fn (Builder $query) => $query->where('division_id', $filters['division_id']))
            ->when($filters['district_id'], fn (Builder $query) => $query->where('district_id', $filters['district_id']))
            ->when($filters['upazila_id'], fn (Builder $query) => $query->where('upazila_id', $filters['upazila_id']))
            ->when($filters['available'] !== null,
                fn (Builder $query) => $query->where('is_available', $filters['available']))
            ->when($filters['eligible'] === true,
                fn (Builder $query) => $query->where(function (Builder $inner) {
                    $gap = (int) config('bloodlagbe.donation_gap_days');
                    $inner->whereNull('last_donation_date')
                        ->orWhere('last_donation_date', '<=', now()->subDays($gap));
                }))
            ->when(filled($filters['search']), fn (Builder $query) => $query->where('name', 'like', '%'.$filters['search'].'%'))
            ->with(['division:id,name', 'district:id,name', 'upazila:id,name'])
            ->orderByDesc('is_available')
            ->orderBy('last_donation_date')
            ->paginate(config('bloodlagbe.per_page', 12))
            ->withQueryString();

        return view('donors.index', [
            'donors' => $donors,
            'divisions' => Division::orderBy('name')->get(),
            'districts' => District::when($filters['division_id'],
                fn (Builder $query) => $query->where('division_id', $filters['division_id']))->orderBy('name')->get(),
            'upazilas' => Upazila::when($filters['district_id'],
                fn (Builder $query) => $query->where('district_id', $filters['district_id']))->orderBy('name')->get(),
            'filters' => $filters,
            'bloodGroups' => config('bloodlagbe.blood_groups'),
            'eligibility' => $this->eligibility,
            // The phone number is only revealed to a viewer who shares an
            // accepted response with the donor.
            'visibleDonorIds' => $this->visibleDonorIds($donors),
        ]);
    }

    /**
     * A single donor profile.
     */
    public function show(User $donor): View
    {
        abort_unless($donor->isDonor(), 404);

        return view('donors.show', [
            'donor' => $donor->load(['division:id,name', 'district:id,name', 'upazila:id,name']),
            'eligibility' => $this->eligibility,
            'canViewPhone' => $this->contacts->canViewDonorPhone(auth()->user(), $donor),
        ]);
    }

    /**
     * The ids of the donors whose phone number the current viewer may see.
     *
     * @param  LengthAwarePaginator<int, User>  $donors
     * @return array<int, int>
     */
    private function visibleDonorIds($donors): array
    {
        $viewer = auth()->user();

        if (! $viewer) {
            return [];
        }

        return $donors
            ->filter(fn (User $donor) => $this->contacts->canViewDonorPhone($viewer, $donor))
            ->pluck('id')
            ->all();
    }

    /**
     * The requested filters, normalised.
     *
     * @return array<string, mixed>
     */
    private function filters(Request $request): array
    {
        return [
            'search' => trim((string) $request->query('search', '')),
            'blood_group' => $request->query('blood_group') ?: null,
            'division_id' => $request->integer('division_id') ?: null,
            'district_id' => $request->integer('district_id') ?: null,
            'upazila_id' => $request->integer('upazila_id') ?: null,
            'available' => $request->has('available') ? $request->boolean('available') : null,
            'eligible' => $request->has('eligible') ? $request->boolean('eligible') : null,
        ];
    }
}
