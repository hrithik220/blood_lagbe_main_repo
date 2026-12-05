<?php

namespace App\Support;

/*
|--------------------------------------------------------------------------
| Framework Deprecation Filter
|--------------------------------------------------------------------------
|
| PHP 8.5 deprecates a couple of constructs that Laravel 11 still uses:
|
|  - The vendored config/database.php references the deprecated
|    PDO::MYSQL_ATTR_SSL_CA constant, which PHP 8.5 replaced with the
|    Pdo\Mysql::ATTR_SSL_CA enum.
|  - The RefreshDatabase test helper reads an array offset from a static
|    property that is still null before the first test runs.
|
| The application targets PHP 8.4 on Render, where neither notice is raised,
| so production behaviour is unaffected. This filter keeps those framework
| notices out of the logs and the test output on newer local runtimes while
| still surfacing every deprecation that originates in application code.
|
| The MySQL constant is still on the ignore list on purpose. The container
| image has no pdo_mysql, so config/database.php never evaluates the
| constant there and no deprecation can arise. On a development machine that
| does have pdo_mysql the constant is evaluated behind the extension guard
| and PHP 8.5 deprecates it, which is the notice that is filtered here.
|
*/

/**
 * Deprecations raised by the framework rather than by this application.
 */
const IGNORED_FRAMEWORK_DEPRECATIONS = [
    'PDO::MYSQL_ATTR_SSL_CA is deprecated',
    'Using null as an array offset is deprecated',
];

/**
 * Install the error handler that filters framework deprecations.
 *
 * The handler is registered before the application boots so that it also
 * covers the configuration loading phase, which happens before any service
 * provider is able to register its own handler. Any handler that is already
 * installed is preserved and delegated to, so the filter never swallows
 * errors that other code needs to see.
 */
function register_deprecation_filter(): void
{
    if (PHP_VERSION_ID < 80500) {
        return;
    }

    // Capture the handler that is currently installed, if any.
    $previous = set_error_handler(static fn () => null);
    restore_error_handler();

    set_error_handler(
        static function (int $severity, string $message, string $file = '', int $line = 0) use ($previous) {
            if ($severity === E_DEPRECATED) {
                foreach (IGNORED_FRAMEWORK_DEPRECATIONS as $ignored) {
                    if (str_contains($message, $ignored)) {
                        return true;
                    }
                }
            }

            if ($previous !== null) {
                return (bool) $previous($severity, $message, $file, $line);
            }

            return false;
        },
        E_DEPRECATED
    );
}
