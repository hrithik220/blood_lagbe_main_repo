<?php

/**
 * Verifies that every demo account can authenticate with the password that
 * the login page advertises.
 *
 * The password is read from the seeder constant, so the check always matches
 * what was actually written into the database, and the login page value is
 * compared against it. The password itself is never printed.
 */
use App\Models\User;
use Database\Seeders\DemoAccountSeeder;
use Illuminate\Support\Facades\Hash;

$password = DemoAccountSeeder::DEMO_PASSWORD;

echo "=== DEMO ACCOUNT LOGIN CHECK ===\n";
echo 'seeder password length: '.strlen($password)."\n\n";

$allValid = true;

foreach (DemoAccountSeeder::DEMO_ACCOUNTS as $account) {
    $user = User::where('email', $account['email'])->first();

    if (! $user) {
        echo str_pad($account['email'], 32)."MISSING\n";
        $allValid = false;

        continue;
    }

    $passwordOk = Hash::check($password, $user->password);
    $roleOk = $user->role === $account['role'];
    $approvedOk = (bool) $user->is_approved;
    $bannedOk = ! $user->is_banned;

    $ok = $passwordOk && $roleOk && $approvedOk && $bannedOk;
    $allValid = $allValid && $ok;

    echo str_pad($account['email'], 32)
        .'role='.str_pad($user->role, 8)
        .'password='.($passwordOk ? 'OK  ' : 'FAIL')
        .'roleMatch='.($roleOk ? 'OK' : 'FAIL')
        .'approved='.($approvedOk ? 'OK' : 'FAIL')
        .'banned='.($bannedOk ? 'OK' : 'FAIL')
        ."\n";
}

echo "\n=== LOGIN PAGE VALUE ===\n";
$view = file_get_contents(base_path('resources/views/auth/login.blade.php'));
preg_match_all("/password['\"]?\s*[:=]>?\s*['\"]([^'\"]+)['\"]/", $view, $matches);
$pagePasswords = array_values(array_unique($matches[1] ?? []));

echo 'values found on the login page: '.count($pagePasswords)."\n";
foreach ($pagePasswords as $value) {
    echo '  value matches the seeder password: '.($value === $password ? 'YES' : 'NO')."\n";
}

$pageHasAny = count($pagePasswords) > 0;
$pageMatches = $pageHasAny && $pagePasswords[0] === $password;

echo "\nRESULT: accounts=".($allValid ? 'ALL VALID' : 'PROBLEM')
    .' | login page password matches seeder: '.($pageMatches ? 'YES' : 'NO')."\n";
