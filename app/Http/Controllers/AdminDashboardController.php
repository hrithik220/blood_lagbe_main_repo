<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\BloodRequest;
use App\Models\DonationHistory;
use App\Models\RequestResponse;
use App\Models\User;
use App\Services\StatsService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function __construct(
        private readonly StatsService $stats,
    ) {}

    /**
     * The admin overview: totals, charts and pending approvals.
     */
    public function index(): View
    {
        return view('dashboards.admin', [
            'stats' => $this->stats,
            'totals' => [
                'donors' => User::where('role', User::ROLE_DONOR)->count(),
                'users' => User::where('role', User::ROLE_USER)->count(),
                'requests' => BloodRequest::count(),
                'fulfilled' => BloodRequest::where('status', BloodRequest::STATUS_FULFILLED)->count(),
                'donations' => DonationHistory::count(),
                'responses' => RequestResponse::count(),
            ],
            'donorsByBloodGroup' => $this->stats->donorsByBloodGroup(),
            'requestsByStatus' => $this->stats->requestsByStatus(),
            'pendingApprovals' => User::where('role', User::ROLE_DONOR)
                ->where('is_approved', false)
                ->count(),
            'recentRequests' => BloodRequest::with('requester:id,name')
                ->latest()->limit(8)->get(),
            'recentUsers' => User::latest()->limit(8)->get(),
        ]);
    }

    /**
     * Manage the users of the platform.
     */
    public function users(Request $request): View
    {
        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'role' => $request->query('role') ?: null,
        ];

        $users = User::query()
            ->when($filters['role'], fn (Builder $q) => $q->where('role', $filters['role']))
            ->when($filters['search'], fn (Builder $q) => $q->where(function (Builder $inner) use ($filters) {
                $like = '%'.$filters['search'].'%';
                $inner->where('name', 'like', $like)->orWhere('email', 'like', $like);
            }))
            ->with(['district:id,name'])
            ->latest()
            ->paginate(config('bloodlagbe.per_page', 15))
            ->withQueryString();

        return view('dashboards.admin-users', [
            'users' => $users,
            'filters' => $filters,
            'roles' => Role::ALL,
        ]);
    }

    /**
     * Moderate the blood requests of the platform.
     */
    public function requests(Request $request): View
    {
        $filters = [
            'status' => $request->query('status') ?: null,
            'search' => trim((string) $request->query('search', '')),
        ];

        $requests = BloodRequest::query()
            ->with(['requester:id,name', 'district:id,name'])
            ->withCount('responses')
            ->when($filters['status'], fn (Builder $q) => $q->where('status', $filters['status']))
            ->when($filters['search'], fn (Builder $q) => $q->search($filters['search']))
            ->latest()
            ->paginate(config('bloodlagbe.per_page', 15))
            ->withQueryString();

        return view('dashboards.admin-requests', [
            'requests' => $requests,
            'filters' => $filters,
            'statuses' => config('bloodlagbe.statuses'),
        ]);
    }

    /**
     * Ban a user account.
     */
    public function ban(Request $request, User $user): RedirectResponse
    {
        $this->authorize('ban', $user);

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $user->update([
            'is_banned' => true,
            'banned_at' => now(),
            'ban_reason' => $validated['reason'] ?? null,
        ]);

        return back()->with('status', $user->name.' has been banned.');
    }

    /**
     * Unban a user account.
     */
    public function unban(User $user): RedirectResponse
    {
        $this->authorize('unban', $user);

        $user->update([
            'is_banned' => false,
            'banned_at' => null,
            'ban_reason' => null,
        ]);

        return back()->with('status', $user->name.' has been unbanned.');
    }

    /**
     * Approve a donor.
     */
    public function approveDonor(User $user): RedirectResponse
    {
        $this->authorize('approve', $user);

        $user->update([
            'is_approved' => true,
            'approved_at' => now(),
        ]);

        return back()->with('status', $user->name.' has been approved as a donor.');
    }

    /**
     * Revoke a donor's approval.
     */
    public function revokeDonorApproval(User $user): RedirectResponse
    {
        $this->authorize('revokeApproval', $user);

        $user->update([
            'is_approved' => false,
            'approved_at' => null,
        ]);

        return back()->with('status', $user->name.'\'s donor approval has been revoked.');
    }
}
