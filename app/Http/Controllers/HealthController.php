<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * The health check endpoint.
 *
 * Render polls this route to decide whether the service is up. It performs a
 * trivial database round trip so a broken connection is reported as a
 * failure rather than a false positive.
 */
class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $database = 'ok';

        try {
            DB::connection()->getPdo();
            DB::connection()->select('select 1');
        } catch (Throwable $exception) {
            report($exception);
            $database = 'unavailable';
        }

        $healthy = $database === 'ok';

        return response()->json([
            'status' => $healthy ? 'ok' : 'degraded',
            'database' => $database,
            'app' => config('app.name'),
            'environment' => app()->environment(),
            'time' => now()->toIso8601String(),
        ], $healthy ? 200 : 503);
    }
}
