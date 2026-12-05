<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\RequestResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class RequesterDashboardController extends Controller
{
    /**
     * The requester dashboard: my requests and their responses.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $requests = BloodRequest::where('requester_id', $user->id)
            ->withCount('responses')
            ->with(['district:id,name', 'responses.donor:id,name,blood_group'])
            ->latest()
            ->paginate(config('bloodlagbe.per_page', 12));

        return view('dashboards.requester', [
            'user' => $user,
            'requests' => $requests,
            'pendingResponses' => RequestResponse::whereIn(
                'blood_request_id',
                BloodRequest::where('requester_id', $user->id)->select('id')
            )
                ->where('status', RequestResponse::STATUS_OFFERED)
                ->with(['donor:id,name,blood_group', 'bloodRequest:id,patient_name,blood_group,hospital'])
                ->latest()
                ->get(),
            'counts' => [
                'total' => BloodRequest::where('requester_id', $user->id)->count(),
                'open' => BloodRequest::where('requester_id', $user->id)->open()->count(),
                'fulfilled' => BloodRequest::where('requester_id', $user->id)
                    ->where('status', BloodRequest::STATUS_FULFILLED)->count(),
                'responses' => RequestResponse::whereIn(
                    'blood_request_id',
                    BloodRequest::where('requester_id', $user->id)->select('id')
                )->count(),
            ],
        ]);
    }
}
