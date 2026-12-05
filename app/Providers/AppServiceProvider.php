<?php

namespace App\Providers;

use App\Models\BloodRequest;
use App\Models\RequestResponse;
use App\Models\User;
use App\Policies\BloodRequestPolicy;
use App\Policies\RequestResponsePolicy;
use App\Policies\UserPolicy;
use App\View\Components\AppLayout;
use App\View\Components\GuestLayout;
use App\View\Components\PublicLayout;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // The layout components are used as <x-layouts.public>, <x-layouts.guest>
        // and <x-layouts.app>. Laravel's auto-discovery derives names from the
        // class name (PublicLayout -> public-layout), so register them
        // explicitly to match the Blade templates.
        Blade::component('layouts.public', PublicLayout::class);
        Blade::component('layouts.guest', GuestLayout::class);
        Blade::component('layouts.app', AppLayout::class);

        Gate::policy(BloodRequest::class, BloodRequestPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(RequestResponse::class, RequestResponsePolicy::class);

        // Convenience gates used by the Blade templates.
        Gate::define('manage-users', fn (User $user) => $user->isAdmin());
        Gate::define('moderate-requests', fn (User $user) => $user->isAdmin());
        Gate::define('view-admin-dashboard', fn (User $user) => $user->isAdmin());
        Gate::define('act-as-donor', fn (User $user) => $user->isDonor() || $user->isAdmin());
        Gate::define('create-requests', fn (User $user) => ! $user->isBanned());
    }
}
