<?php

namespace App\Http\Middleware;

use App\Models\BloodRequest;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

/**
 * Expires blood requests whose needed-by date has passed.
 *
 * The Render free plan does not run a cron worker, so this middleware gives
 * the application an expiry mechanism without one. It runs at most once
 * every fifteen minutes, tracked in the cache, which keeps the cost of each
 * request negligible.
 */
class ExpireStaleRequests
{
    /**
     * The cache key holding the timestamp of the last expiry sweep.
     */
    private const CACHE_KEY = 'bloodlagbe:requests-expired-at';

    /**
     * The minimum number of minutes between two expiry sweeps.
     */
    private const INTERVAL_MINUTES = 15;

    public function handle(Request $request, Closure $next): Response
    {
        $this->expireStaleRequests();

        return $next($request);
    }

    /**
     * Flip overdue requests to the expired status, at most once per interval.
     */
    private function expireStaleRequests(): void
    {
        try {
            $lastRun = Cache::get(self::CACHE_KEY);

            if ($lastRun !== null && now()->diffInMinutes($lastRun) < self::INTERVAL_MINUTES) {
                return;
            }

            // The table may not exist yet, for example on a fresh install
            // before the migrations have run.
            if (! Schema::hasTable('blood_requests')) {
                return;
            }

            BloodRequest::query()
                ->open()
                ->whereDate('needed_by', '<', now()->subDays((int) config('bloodlagbe.expire_after_days', 1))->toDateString())
                ->update([
                    'status' => BloodRequest::STATUS_EXPIRED,
                    'updated_at' => now(),
                ]);

            Cache::put(self::CACHE_KEY, now(), now()->addHour());
        } catch (\Throwable $exception) {
            // Housekeeping must never break a page request. The scheduled
            // command covers the cases where this sweep fails.
            report($exception);
        }
    }
}
