<?php

use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\ExpireStaleRequests;
use App\Http\Middleware\ForceHttps;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

require_once __DIR__.'/../app/Support/deprecation_filter.php';

App\Support\register_deprecation_filter();

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            /*
             * The role middleware test routes are only registered while the
             * application is running in the testing environment, so they
             * never reach production.
             */
            if (app()->environment('testing')) {
                Route::middleware('auth')->group(function () {
                    Route::get('/role-test/user-only', fn () => response('user area'))
                        ->middleware('role:user,donor,admin')
                        ->name('role-test.user');

                    Route::get('/role-test/donor-only', fn () => response('donor area'))
                        ->middleware('role:donor')
                        ->name('role-test.donor');

                    Route::get('/role-test/admin-only', fn () => response('admin area'))
                        ->middleware('role:admin')
                        ->name('role-test.admin');
                });
            }
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
        ]);

        $middleware->redirectGuestsTo(fn () => route('login'));

        // Expires overdue blood requests without needing a cron worker,
        // which the Render free plan does not provide.
        $middleware->append(ExpireStaleRequests::class);

        // Redirect plain HTTP to HTTPS in production.
        $middleware->append(ForceHttps::class);

        // Render terminates TLS at its edge and forwards the original
        // protocol in X-Forwarded-Proto. Trusting the proxy makes Laravel
        // build https:// URLs and mark the session cookie as secure.
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR
                | Request::HEADER_X_FORWARDED_HOST
                | Request::HEADER_X_FORWARDED_PORT
                | Request::HEADER_X_FORWARDED_PROTO
                | Request::HEADER_X_FORWARDED_AWS_ELB,
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();

return $app;
