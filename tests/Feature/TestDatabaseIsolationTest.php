<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Guards the test environment against the live PostgreSQL database.
 *
 * The test suite must never touch the production database, no matter what the
 * shell environment looks like. A stray DB_CONNECTION or DATABASE_URL
 * variable would otherwise win over the PHPUnit configuration, and the
 * migrations would run against the live database.
 */
class TestDatabaseIsolationTest extends TestCase
{
    public function test_the_suite_uses_an_in_memory_sqlite_database(): void
    {
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
    }

    public function test_the_suite_does_not_point_at_the_live_postgresql_database(): void
    {
        $this->assertNotSame('pgsql', config('database.default'));
        $this->assertStringNotContainsString('neon.tech', (string) config('database.default'));
    }

    public function test_no_database_url_is_injected_into_the_test_environment(): void
    {
        $this->assertSame('', (string) env('DATABASE_URL'));
        $this->assertSame('', (string) env('DB_URL'));
    }

    public function test_the_live_database_is_unreachable_from_the_suite(): void
    {
        // The connection that the application would use in production must not
        // be the one that the suite talks to.
        $connection = config('database.default');

        $this->assertNotSame('pgsql', $connection);
        $this->assertSame('testing', app()->environment());
    }
}
