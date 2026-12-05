<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

/**
 * Seeds the database, but only when it is still empty.
 *
 * The Render entrypoint calls this after running the migrations, so that the
 * first deploy gets demo data while every later deploy leaves the data that
 * is already in the database untouched.
 */
class SeedIfEmptyCommand extends Command
{
    protected $signature = 'db:seed-if-empty {--seeder=database-seeders} {--force : Run the seeder without asking for confirmation in production}';

    protected $description = 'Seed the database only when it contains no users.';

    public function handle(): int
    {
        if (User::exists()) {
            $this->info('Users already exist, skipping the seeder.');

            return self::SUCCESS;
        }

        $this->info('Database is empty, running the seeder.');

        $exitCode = Artisan::call('db:seed', [
            '--seeder' => $this->option('seeder'),
            '--force' => true,
        ]);

        $this->line(Artisan::output());

        return $exitCode;
    }
}
