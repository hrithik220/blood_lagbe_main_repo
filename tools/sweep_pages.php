<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);

$paths = [
    '/',
    '/about',
    '/donation-tips',
    '/contact',
    '/login',
    '/register',
    '/forgot-password',
    '/donors',
    '/requests',
    '/health',
];

foreach ($paths as $path) {
    try {
        $request = Request::create($path, 'GET');
        $response = $kernel->handle($request);
        $status = $response->getStatusCode();
        $note = '';
        if ($status >= 400) {
            $note = ' <<< '.substr(strip_tags($response->getContent()), 0, 200);
        }
        printf("%-20s %d%s\n", $path, $status, $note);
    } catch (Throwable $exception) {
        printf("%-20s EXCEPTION %s: %s\n    at %s:%d\n", $path, get_class($exception), $exception->getMessage(), $exception->getFile(), $exception->getLine());
    }
}
