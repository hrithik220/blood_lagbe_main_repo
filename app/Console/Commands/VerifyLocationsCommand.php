<?php

namespace App\Console\Commands;

use App\Models\District;
use App\Models\Division;
use App\Models\Upazila;
use Illuminate\Console\Command;

class VerifyLocationsCommand extends Command
{
    protected $signature = 'bloodlagbe:verify-locations';

    protected $description = 'Print a summary of the seeded Bangladesh locations.';

    public function handle(): int
    {
        $this->info('divisions='.Division::count());
        $this->info('districts='.District::count());
        $this->info('upazilas='.Upazila::count());

        Division::with('districts')->orderBy('id')->get()->each(function (Division $division) {
            $this->line($division->name.' => '.$division->districts->count());
        });

        return self::SUCCESS;
    }
}
