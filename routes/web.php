<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\BloodRequestController;
use App\Http\Controllers\DonorDashboardController;
use App\Http\Controllers\DonorProfileController;
use App\Http\Controllers\DonorSearchController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\RequesterDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/about', [PublicPageController::class, 'about'])->name('about');
Route::get('/donation-tips', [PublicPageController::class, 'donationTips'])->name('donation-tips');
Route::get('/contact', [PublicPageController::class, 'contact'])->name('contact');

// Health check, polled by Render to decide whether the service is up.
Route::get('/health', HealthController::class)->name('health');

Route::get('/donors', [DonorSearchController::class, 'index'])->name('donors.index');
Route::get('/donors/{donor}', [DonorSearchController::class, 'show'])->name('donors.show');

Route::get('/requests', [BloodRequestController::class, 'index'])->name('requests.index');

// The identifier is constrained to a number so that this route cannot
// shadow the literal paths such as /requests/create.
Route::get('/requests/{bloodRequest}', [BloodRequestController::class, 'show'])
    ->whereNumber('bloodRequest')
    ->name('requests.show');

/*
|--------------------------------------------------------------------------
| Location lookup, used by the dependent dropdowns
|--------------------------------------------------------------------------
*/

Route::prefix('api/locations')->group(function () {
    Route::get('/divisions', [LocationController::class, 'divisions'])->name('api.locations.divisions');
    Route::get('/districts', [LocationController::class, 'districts'])->name('api.locations.districts');
    Route::get('/upazilas', [LocationController::class, 'upazilas'])->name('api.locations.upazilas');
});

/*
|--------------------------------------------------------------------------
| Authenticated routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isDonor()) {
            return redirect()->route('donor.dashboard');
        }

        return redirect()->route('requester.dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');

    // Blood requests
    Route::get('/requests/create', [BloodRequestController::class, 'create'])->name('requests.create');
    Route::post('/requests', [BloodRequestController::class, 'store'])->name('requests.store');
    Route::get('/requests/{bloodRequest}/edit', [BloodRequestController::class, 'edit'])->name('requests.edit');
    Route::put('/requests/{bloodRequest}', [BloodRequestController::class, 'update'])->name('requests.update');
    Route::post('/requests/{bloodRequest}/approve', [BloodRequestController::class, 'approve'])->name('requests.approve');
    Route::post('/requests/{bloodRequest}/fulfil', [BloodRequestController::class, 'fulfil'])->name('requests.fulfil');
    Route::post('/requests/{bloodRequest}/cancel', [BloodRequestController::class, 'cancel'])->name('requests.cancel');

    // Donor response flow
    Route::post('/requests/{bloodRequest}/respond', [BloodRequestController::class, 'respond'])->name('requests.respond');
    Route::post('/requests/{bloodRequest}/responses/{response}/accept', [BloodRequestController::class, 'acceptResponse'])->name('requests.responses.accept');
    Route::post('/requests/{bloodRequest}/responses/{response}/decline', [BloodRequestController::class, 'declineResponse'])->name('requests.responses.decline');
    Route::post('/requests/{bloodRequest}/responses/{response}/withdraw', [BloodRequestController::class, 'withdrawResponse'])->name('requests.responses.withdraw');

    /*
    |--------------------------------------------------------------------------
    | Donor area
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:donor,admin')->group(function () {
        Route::get('/donor', [DonorDashboardController::class, 'index'])->name('donor.dashboard');
        Route::get('/donor/requests', [DonorDashboardController::class, 'requests'])->name('donor.requests');
        Route::get('/donor/history', [DonorDashboardController::class, 'history'])->name('donor.history');
        Route::get('/donor/profile', [DonorProfileController::class, 'edit'])->name('donor.profile.edit');
        Route::put('/donor/profile', [DonorProfileController::class, 'update'])->name('donor.profile.update');
        Route::post('/donor/availability', [DonorProfileController::class, 'toggleAvailability'])->name('donor.availability');
    });

    /*
    |--------------------------------------------------------------------------
    | Requester area
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:user,donor,admin')->group(function () {
        Route::get('/my-requests', [RequesterDashboardController::class, 'index'])->name('requester.dashboard');
    });

    /*
    |--------------------------------------------------------------------------
    | Admin area
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/users', [AdminDashboardController::class, 'users'])->name('admin.users');
        Route::get('/requests', [AdminDashboardController::class, 'requests'])->name('admin.requests');

        Route::post('/users/{user}/ban', [AdminDashboardController::class, 'ban'])->name('admin.users.ban');
        Route::post('/users/{user}/unban', [AdminDashboardController::class, 'unban'])->name('admin.users.unban');
        Route::post('/users/{user}/approve', [AdminDashboardController::class, 'approveDonor'])->name('admin.users.approve');
        Route::post('/users/{user}/revoke-approval', [AdminDashboardController::class, 'revokeDonorApproval'])->name('admin.users.revoke-approval');
    });
});

require __DIR__.'/auth.php';
