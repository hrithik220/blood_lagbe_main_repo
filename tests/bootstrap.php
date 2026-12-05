<?php

/*
|--------------------------------------------------------------------------
| Test Bootstrap
|--------------------------------------------------------------------------
|
| PHPUnit bootstrap for the test suite.
|
| The deprecation filter lives in app/Support/deprecation_filter.php and is
| installed by bootstrap/app.php, so it also covers the configuration
| loading phase.
|
| The database isolation below is the important part. The test suite must
| never talk to the live PostgreSQL database, not even when the shell that
| starts the suite carries a DB_CONNECTION or DATABASE_URL variable. The
| PHPUnit configuration cannot enforce this on its own, because the framework
| reads the environment through the Dotenv repository, which also looks at
| $_SERVER, and a variable that was exported in the shell is present there.
|
| The variables are therefore cleared here, before the framework boots and
| reads the configuration for the first time. The PHPUnit configuration then
| supplies the in-memory SQLite database.
|
*/

require_once __DIR__.'/../vendor/autoload.php';

/*
 * The application environment is forced to "testing". The framework decides
 * which environment file it loads by looking at APP_ENV, so this has to be
 * set before the framework boots. With it set, Laravel loads .env.testing
 * instead of .env, and .env.testing points at an in-memory SQLite database.
 */
putenv('APP_ENV=testing');
$_ENV['APP_ENV'] = 'testing';
$_SERVER['APP_ENV'] = 'testing';

/*
 * The variables that would point the suite at a real database. They are
 * removed from every place the framework and the operating system look for
 * them, so that the configuration falls back to the values of the PHPUnit
 * configuration and of the .env.testing file.
 */
$isolatedVariables = [
    'DB_CONNECTION',
    'DB_DATABASE',
    'DB_HOST',
    'DB_PORT',
    'DB_USERNAME',
    'DB_PASSWORD',
    'DB_URL',
    'DATABASE_URL',
    'DB_SSLMODE',
];

foreach ($isolatedVariables as $name) {
    putenv($name);
    unset($_ENV[$name], $_SERVER[$name]);
}
