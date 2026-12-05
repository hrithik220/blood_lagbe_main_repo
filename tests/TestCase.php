<?php

namespace Tests;

use Database\Seeders\LocationSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Seed the Bangladesh locations so tests can create donors and
     * requests that belong to real districts.
     */
    protected function seedLocations(): void
    {
        $this->seed(LocationSeeder::class);
    }
}
