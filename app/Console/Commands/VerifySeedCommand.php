<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class VerifySeedCommand extends Command
{
    protected $signature = 'bloodlagbe:verify-seed';

    protected $description = 'Print a summary of the seeded demo accounts.';

    public function handle(): int
    {
        $this->info('users total   = '.User::count());
        $this->info('admins        = '.User::where('role', User::ROLE_ADMIN)->count());
        $this->info('donors        = '.User::where('role', User::ROLE_DONOR)->count());
        $this->info('requesters    = '.User::where('role', User::ROLE_USER)->count());
        $this->info('available     = '.User::where('is_available', true)->count());
        $this->info('with phone    = '.User::whereNotNull('phone')->count());
        $this->info('divisions hit = '.User::whereNotNull('division_id')->distinct('division_id')->count('division_id'));

        $gap = (int) config('bloodlagbe.donation_gap_days');
        $eligible = User::where('role', User::ROLE_DONOR)
            ->where(fn ($q) => $q->whereNull('last_donation_date')
                ->orWhere('last_donation_date', '<=', now()->subDays($gap)))
            ->count();
        $this->info("eligible donors (gap {$gap}d) = ".$eligible);

        return self::SUCCESS;
    }
}
