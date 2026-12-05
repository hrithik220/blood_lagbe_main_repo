<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBloodRequestRequest;
use App\Http\Requests\UpdateBloodRequestRequest;
use App\Models\BloodRequest;
use App\Models\District;
use App\Models\Division;
use App\Models\RequestResponse;
use App\Models\Upazila;
use App\Services\RequestMatchingService;
use App\Services\RequestResponseService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BloodRequestController extends Controller
{
    public function __construct(
        private readonly RequestResponseService $responses,
        private readonly RequestMatchingService $matching,
    ) {}

    /**
     * The public list of blood requests.
     */
    public function index(Request $request): View
    {
        $filters = [
            'blood_group' => $request->query('blood_group') ?: null,
            'urgency' => $request->query('urgency') ?: null,
            'district_id' => $request->integer('district_id') ?: null,
            'status' => $request->query('status') ?: null,
            'search' => trim((string) $request->query('search', '')),
        ];

        $requests = BloodRequest::query()
            ->with(['requester:id,name', 'district:id,name'])
            ->when($filters['blood_group'], fn (Builder $q) => $q->where('blood_group', $filters['blood_group']))
            ->when($filters['urgency'], fn (Builder $q) => $q->where('urgency', $filters['urgency']))
            ->when($filters['district_id'], fn (Builder $q) => $q->where('district_id', $filters['district_id']))
            ->when($filters['status'], fn (Builder $q) => $q->where('status', $filters['status']))
            ->when($filters['search'], fn (Builder $q) => $q->search($filters['search']))
            ->orderByRaw("CASE urgency WHEN 'Critical' THEN 0 WHEN 'Urgent' THEN 1 ELSE 2 END")
            ->orderBy('needed_by')
            ->paginate(config('bloodlagbe.per_page', 12))
            ->withQueryString();

        return view('requests.index', [
            'requests' => $requests,
            'divisions' => Division::orderBy('name')->get(),
            'districts' => District::when($filters['district_id'],
                fn (Builder $q) => $q->where('division_id', District::find($filters['district_id'])?->division_id))->orderBy('name')->get(),
            'filters' => $filters,
            'bloodGroups' => config('bloodlagbe.blood_groups'),
            'urgencyLevels' => config('bloodlagbe.urgency_levels'),
            'statuses' => config('bloodlagbe.statuses'),
        ]);
    }

    /**
     * A single request, with its responses.
     */
    public function show(BloodRequest $bloodRequest): View
    {
        $bloodRequest->load(['requester:id,name,phone,district_id,division_id', 'district:id,name', 'responses.donor:id,name,blood_group,phone,last_donation_date']);

        $user = auth()->user();
        $isOwner = $user && $bloodRequest->requester_id === $user->id;
        $isAdmin = $user?->isAdmin() ?? false;

        // Contact details are only revealed to the two sides of an accepted
        // response.
        $revealed = $isOwner || $isAdmin
            || $bloodRequest->responses->contains(fn (RequestResponse $r) => $r->status === RequestResponse::STATUS_ACCEPTED
                && ($r->donor_id === $user?->id || $bloodRequest->requester_id === $user?->id));

        return view('requests.show', [
            'request' => $bloodRequest,
            'isOwner' => $isOwner,
            'isAdmin' => $isAdmin,
            'revealContacts' => $revealed,
            'myResponse' => $user
                ? $bloodRequest->responses->firstWhere('donor_id', $user->id)
                : null,
            'canRespond' => $user?->can('respond', $bloodRequest) ?? false,
        ]);
    }

    /**
     * The form for publishing a request.
     */
    public function create(): View
    {
        return view('requests.create', [
            'divisions' => Division::orderBy('name')->get(),
            'districts' => collect(),
            'upazilas' => collect(),
            'bloodGroups' => config('bloodlagbe.blood_groups'),
            'urgencyLevels' => config('bloodlagbe.urgency_levels'),
        ]);
    }

    /**
     * Publish a request.
     */
    public function store(StoreBloodRequestRequest $request): RedirectResponse
    {
        $bloodRequest = BloodRequest::create([
            ...$request->payload(),
            'requester_id' => $request->user()->id,
            'status' => BloodRequest::STATUS_PENDING,
            'expires_at' => now()->addDays((int) config('bloodlagbe.expire_after_days', 1)),
        ]);

        return redirect()
            ->route('requests.show', $bloodRequest)
            ->with('status', 'Your blood request has been published.');
    }

    /**
     * The form for editing a request.
     */
    public function edit(BloodRequest $bloodRequest): View
    {
        $this->authorize('update', $bloodRequest);

        return view('requests.edit', [
            'request' => $bloodRequest,
            'divisions' => Division::orderBy('name')->get(),
            'districts' => District::where('division_id', $bloodRequest->requester?->division_id)->orderBy('name')->get(),
            'upazilas' => Upazila::where('district_id', $bloodRequest->district_id)->orderBy('name')->get(),
            'bloodGroups' => config('bloodlagbe.blood_groups'),
            'urgencyLevels' => config('bloodlagbe.urgency_levels'),
        ]);
    }

    /**
     * Update a request.
     */
    public function update(UpdateBloodRequestRequest $request, BloodRequest $bloodRequest): RedirectResponse
    {
        $bloodRequest->update($request->payload());

        return redirect()
            ->route('requests.show', $bloodRequest)
            ->with('status', 'Your request has been updated.');
    }

    /**
     * Approve a request.
     */
    public function approve(BloodRequest $bloodRequest): RedirectResponse
    {
        $this->authorize('approve', $bloodRequest);

        $this->responses->approve($bloodRequest);

        return back()->with('status', 'The request has been approved.');
    }

    /**
     * Mark a request as fulfilled.
     */
    public function fulfil(BloodRequest $bloodRequest): RedirectResponse
    {
        $this->authorize('fulfil', $bloodRequest);

        $this->responses->fulfil($bloodRequest);

        return back()->with('status', 'The request has been marked as fulfilled.');
    }

    /**
     * Cancel a request.
     */
    public function cancel(BloodRequest $bloodRequest): RedirectResponse
    {
        $this->authorize('cancel', $bloodRequest);

        $this->responses->cancel($bloodRequest);

        return back()->with('status', 'The request has been cancelled.');
    }

    /**
     * A donor offers to donate.
     */
    public function respond(Request $request, BloodRequest $bloodRequest): RedirectResponse
    {
        $this->authorize('respond', $bloodRequest);

        $validated = $request->validate([
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->responses->offer($bloodRequest, $request->user(), $validated['message'] ?? null);

        return back()->with('status', 'Thank you. The requester has been notified of your offer.');
    }

    /**
     * The requester accepts a donor's offer.
     */
    public function acceptResponse(BloodRequest $bloodRequest, RequestResponse $response): RedirectResponse
    {
        $this->authorize('acceptResponse', $bloodRequest);

        DB::transaction(function () use ($bloodRequest, $response) {
            // Only one donor can be accepted for a request at a time.
            $bloodRequest->responses()
                ->where('status', RequestResponse::STATUS_ACCEPTED)
                ->where('id', '!=', $response->id)
                ->update(['status' => RequestResponse::STATUS_DECLINED, 'declined_at' => now()]);

            $this->responses->accept($response);

            if ($bloodRequest->status === BloodRequest::STATUS_PENDING) {
                $bloodRequest->update([
                    'status' => BloodRequest::STATUS_APPROVED,
                    'approved_at' => now(),
                ]);
            }
        });

        return back()->with('status', 'The donor has been accepted. Contact details are now visible to both of you.');
    }

    /**
     * The requester declines a donor's offer.
     */
    public function declineResponse(BloodRequest $bloodRequest, RequestResponse $response): RedirectResponse
    {
        $this->authorize('acceptResponse', $bloodRequest);

        $this->responses->decline($response);

        return back()->with('status', 'The offer has been declined.');
    }

    /**
     * A donor withdraws their own offer.
     */
    public function withdrawResponse(BloodRequest $bloodRequest, RequestResponse $response): RedirectResponse
    {
        $this->authorize('withdraw', $response);

        $this->responses->withdraw($response);

        return back()->with('status', 'Your offer has been withdrawn.');
    }
}
