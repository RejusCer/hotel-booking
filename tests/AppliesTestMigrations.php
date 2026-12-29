<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;

trait AppliesTestMigrations
{
    use RefreshDatabase;

    // Apply pending migrations only. Each test runs inside a rolled-back transaction.
    protected function migrateDatabases(): void
    {
        $this->artisan('migrate')->assertSuccessful();
    }
}
