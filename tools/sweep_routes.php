<?php

/**
 * Development helper: sweeps the public routes and reports the HTTP status,
 * any exception, and whether the response contains a Laravel error page.
 *
 * Usage: php tools/sweep_routes.php
 */
$base = $argv[1] ?? 'http://127.0.0.1:8123';

$routes = [
    'GET' => [
        '/' => 'home',
        '/register' => 'register',
        '/login' => 'login',
        '/forgot-password' => 'forgot password',
        '/reset-password/abc' => 'reset password',
        '/up' => 'health check',
    ],
];

$failures = 0;

foreach ($routes as $method => $paths) {
    foreach ($paths as $path => $label) {
        $url = $base.$path;

        $context = stream_context_create([
            'http' => [
                'method' => $method,
                'ignore_errors' => true,
                'timeout' => 30,
                'header' => "Accept: text/html\r\n",
            ],
        ]);

        $body = @file_get_contents($url, false, $context);

        if ($body === false) {
            printf("[FAIL] %-6s %-24s -> request failed\n", $method, $path);
            $failures++;

            continue;
        }

        $status = 0;
        foreach ($http_response_header as $header) {
            if (preg_match('#^HTTP/\S+\s+(\d{3})#', $header, $m)) {
                $status = (int) $m[1];
            }
        }

        $hasError = str_contains($body, 'Whoops')
            || str_contains($body, 'Symfony\Component\ErrorHandler')
            || str_contains($body, 'Internal Server Error')
            || str_contains($body, 'Stack trace');

        $hasAsset = str_contains($body, '/build/assets/');

        $flag = $status < 400 && ! $hasError ? 'OK  ' : 'FAIL';

        if ($flag === 'FAIL') {
            $failures++;
        }

        printf("[%s] %-6s %-24s -> %d | assets:%s | error:%s\n",
            $flag, $method, $path, $status, $hasAsset ? 'yes' : 'NO', $hasError ? 'YES' : 'no');
    }
}

echo "\n".($failures === 0 ? 'All public routes OK.' : $failures.' route(s) with problems.')."\n";

exit($failures === 0 ? 0 : 1);
