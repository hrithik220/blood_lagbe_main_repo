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
| loading phase. This file only needs to make sure the framework autoloader
| is available before the suite starts.
|
*/

require_once __DIR__.'/../vendor/autoload.php';
