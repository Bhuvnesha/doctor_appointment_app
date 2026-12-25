<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Creates (or updates) the first admin account from environment variables,
 * so no real password is ever committed to the repository.
 *
 * Set these in your local .env (never commit real values):
 *
 *   ADMIN_NAME="Your Name"
 *   ADMIN_EMAIL=you@example.com
 *   ADMIN_PASSWORD=a-long-random-password
 *
 * Then run: php artisan db:seed --class=AdminUserSeeder
 *
 * Re-running the seeder with a new ADMIN_PASSWORD resets that admin's
 * password. If ADMIN_EMAIL / ADMIN_PASSWORD are not set, it does nothing.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            $this->command?->warn(
                'AdminUserSeeder skipped: set ADMIN_EMAIL and ADMIN_PASSWORD in .env to create the first admin.'
            );

            return;
        }

        if (strlen($password) < 12) {
            $this->command?->error(
                'AdminUserSeeder aborted: ADMIN_PASSWORD must be at least 12 characters.'
            );

            return;
        }

        $admin = User::firstOrNew(['email' => $email]);
        $admin->name = env('ADMIN_NAME', 'Administrator');
        $admin->password = $password; // hashed by the model's `hashed` cast
        $admin->role = User::ROLE_ADMIN;
        $admin->save();

        $this->command?->info("Admin user ready: {$email}");
    }
}
