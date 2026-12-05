<?php

use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Scheduled Tasks
|--------------------------------------------------------------------------
|
| The Render free plan does not guarantee a running cron worker, so the
| expiry task is also triggered opportunistically from the request path by
| the ExpireStaleRequests middleware. The schedule below is used when a
| scheduler is available.
|
*/

Schedule::command('requests:expire')
    ->hourly()
    ->withoutOverlapping();
