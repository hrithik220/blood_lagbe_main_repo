<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateDonorProfileRequest;
use App\Models\District;
use App\Models\Division;
use App\Models\Upazila;
use App\Services\EligibilityService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DonorProfileController extends Controller
{
    public function __construct(
        private readonly EligibilityService $eligibility,
    ) {}

    /**
     * The donor profile form.
     */
    public function edit(Request $request): View
    {
        $donor = $request->user();

        return view('donors.profile', [
            'donor' => $donor,
            'eligibility' => $this->eligibility,
            'divisions' => Division::orderBy('name')->get(),
            'districts' => District::where('division_id', $donor->division_id)->orderBy('name')->get(),
            'upazilas' => Upazila::where('district_id', $donor->district_id)->orderBy('name')->get(),
            'bloodGroups' => config('bloodlagbe.blood_groups'),
        ]);
    }

    /**
     * Save the donor profile.
     */
    public function update(UpdateDonorProfileRequest $request): RedirectResponse
    {
        $donor = $request->user();
        $donor->update($request->payload());

        return redirect()
            ->route('donor.profile.edit')
            ->with('status', 'Your donor profile has been updated.');
    }

    /**
     * Toggle whether the donor is available to receive requests.
     */
    public function toggleAvailability(Request $request): RedirectResponse
    {
        $donor = $request->user();

        $donor->update([
            'is_available' => ! $donor->is_available,
        ]);

        return back()->with('status', $donor->is_available
            ? 'You are now marked as available to donate.'
            : 'You are now marked as unavailable.');
    }
}
