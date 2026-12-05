<?php

/**
 * Read only inspection of the connected database.
 *
 * Reports the row count of every table and lists the user accounts, so that
 * leftover data from a test run can be detected without printing any
 * credential.
 */
$tables = [
    'users',
    'blood_requests',
    'request_responses',
    'donation_histories',
    'notifications',
    'sessions',
    'cache',
    'jobs',
    'job_batches',
    'failed_jobs',
    'districts',
    'divisions',
    'upazilas',
    'blood_groups',
];

echo "=== ROW COUNTS ===\n";
foreach ($tables as $table) {
    try {
        $count = DB::table($table)->count();
        echo str_pad($table, 24).$count."\n";
    } catch (Throwable $e) {
        echo str_pad($table, 24).'(table missing)'.PHP_EOL;
    }
}

echo "\n=== USERS ===\n";
try {
    $users = DB::table('users')
        ->orderBy('id')
        ->get(['id', 'name', 'email', 'role', 'is_banned', 'created_at']);

    foreach ($users as $user) {
        echo implode(' | ', [
            'id='.$user->id,
            'role='.$user->role,
            'banned='.(int) $user->is_banned,
            'email='.$user->email,
            'created='.substr((string) $user->created_at, 0, 19),
        ])."\n";
    }
    echo 'total users: '.$users->count()."\n";
} catch (Throwable $e) {
    echo 'could not read users: '.$e->getMessage()."\n";
}
