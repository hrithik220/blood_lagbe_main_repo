<?php

require __DIR__.'/../vendor/autoload.php';

use App\Models\BloodRequest;
use App\Models\User;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

/**
 * Collect every internal link from the rendered HTML.
 */
function collectLinks(string $html): array
{
    preg_match_all('/href="([^"]+)"/', $html, $matches);

    $links = [];

    foreach ($matches[1] as $href) {
        if (str_starts_with($href, 'http') || str_starts_with($href, 'mailto:') || str_starts_with($href, 'tel:') || str_starts_with($href, '#') || $href === '') {
            continue;
        }

        $links[] = parse_url($href, PHP_URL_PATH) ?? $href;
    }

    return array_values(array_unique($links));
}

/**
 * Check that a link resolves to a registered route.
 */
function isKnownRoute(string $path): bool
{
    foreach (app('router')->getRoutes() as $route) {
        if ($route->uri() === ltrim($path, '/')) {
            return true;
        }
    }

    return false;
}

$admin = User::where('role', User::ROLE_ADMIN)->first();
$donor = User::where('role', User::ROLE_DONOR)->first();
$requester = User::where('role', User::ROLE_USER)->first();
$request = BloodRequest::first();

$pages = [
    '/' => null,
    '/about' => null,
    '/donation-tips' => null,
    '/contact' => null,
    '/login' => null,
    '/register' => null,
    '/donors' => null,
    '/requests' => null,
    '/donor' => $donor,
    '/donor/requests' => $donor,
    '/donor/history' => $donor,
    '/donor/profile' => $donor,
    '/my-requests' => $requester,
    '/requests/create' => $requester,
    '/admin' => $admin,
    '/admin/users' => $admin,
    '/admin/requests' => $admin,
    '/notifications' => $requester,
];

$problems = [];

foreach ($pages as $path => $as) {
    if ($as) {
        Auth::guard('web')->setUser($as);
    }

    try {
        $request = Request::create($path, 'GET');
        $response = $kernel->handle($request);

        if ($response->getStatusCode() !== 200) {
            $problems[] = "$path returned ".$response->getStatusCode();

            continue;
        }

        foreach (collectLinks($response->getContent()) as $link) {
            if (! isKnownRoute($link)) {
                $problems[] = "$path links to an unknown route: $link";
            }
        }
    } catch (Throwable $exception) {
        $problems[] = "$path threw ".get_class($exception).': '.$exception->getMessage();
    } finally {
        Auth::guard('web')->forgetUser();
    }
}

if ($problems === []) {
    echo 'OK: no broken links found across '.count($pages)." pages\n";
} else {
    echo "PROBLEMS:\n";

    foreach (array_unique($problems) as $problem) {
        echo "  - $problem\n";
    }
}
