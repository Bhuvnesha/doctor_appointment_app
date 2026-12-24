<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * The default Laravel "Test User" (test@example.com) is intentionally
     * not created: with real auth in place, a known-password account would
     * be a liability. The first admin is created from ADMIN_* env vars.
     */
    public function run(): void
    {
        $this->call(AdminUserSeeder::class);
    }
}
