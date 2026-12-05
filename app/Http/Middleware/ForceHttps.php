<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Redirects plain HTTP requests to HTTPS.
 *
 * Render terminates TLS at its edge, so the container only ever sees plain
 * HTTP. Laravel is configured to trust the proxy, which restores the
 * original https scheme on the request. This middleware then makes sure a
 * visitor who typed the bare domain is redirected to the secure URL.
 */
class ForceHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! app()->environment('production')) {
            return $next($request);
        }

        if ($request->isSecure()) {
            return $next($request);
        }

        return redirect()->secure($request->getRequestUri(), 301);
    }
}
