<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * The order matters: the locations have to exist before the users can
     * be attached to a division, district and upazila, and the users have to
     * exist before the requests can reference them.
     */
    public function run(): void
    {
        $this->call([
            LocationSeeder::class,
            DemoAccountSeeder::class,
            UserSeeder::class,
            BloodRequestSeeder::class,
        ]);
    }
}
