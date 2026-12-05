<?php

namespace App\Http\Controllers;

use App\Models\DonationHistory;
use App\Models\RequestResponse;
use App\Services\EligibilityService;
use App\Services\RequestMatchingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DonorDashboardController extends Controller
{
    public function __construct(
        private readonly EligibilityService $eligibility,
        private readonly RequestMatchingService $matching,
    ) {}

    /**
     * The donor dashboard: eligibility, matching requests and history.
     */
    public function index(Request $request): View
    {
        $donor = $request->user();

        // Requests that match this donor's blood group and area.
        $matchingRequests = $this->matching->requestsForDonor($donor)
            ->whereNotIn('id', $this->matching->respondedRequestIds($donor))
            ->paginate(config('bloodlagbe.per_page', 12));

        return view('dashboards.donor', [
            'donor' => $donor,
            'eligibility' => $this->eligibility,
            'matchingRequests' => $matchingRequests,
            'history' => DonationHistory::where('donor_id', $donor->id)
                ->with('bloodRequest:id,patient_name,blood_group,hospital')
                ->latest('donated_at')
                ->get(),
            'myResponses' => RequestResponse::where('donor_id', $donor->id)
                ->with('bloodRequest:id,patient_name,blood_group,hospital,status')
                ->latest()
                ->limit(5)
                ->get(),
            'totalDonations' => DonationHistory::where('donor_id', $donor->id)->count(),
        ]);
    }

    /**
     * The full list of requests that match this donor.
     */
    public function requests(Request $request): View
    {
        $donor = $request->user();

        return view('dashboards.donor-requests', [
            'donor' => $donor,
            'eligibility' => $this->eligibility,
            'requests' => $this->matching->requestsForDonor($donor)->paginate(config('bloodlagbe.per_page', 12)),
            'myResponses' => $request->user()->requestResponses()
                ->with('bloodRequest:id,patient_name,blood_group,hospital,status')
                ->latest()
                ->get(),
        ]);
    }

    /**
     * The donor's own donation history.
     */
    public function history(Request $request): View
    {
        return view('dashboards.donor-history', [
            'donor' => $request->user(),
            'eligibility' => $this->eligibility,
            'history' => DonationHistory::where('donor_id', $request->user()->id)
                ->with('bloodRequest:id,patient_name,blood_group,hospital')
                ->latest('donated_at')
                ->paginate(config('bloodlagbe.per_page', 12)),
        ]);
    }
}
