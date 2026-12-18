<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Create the dashboard admin user.
     *
     * Credentials can be overridden in .env before seeding:
     *   SEED_ADMIN_NAME=Admin
     *   SEED_ADMIN_EMAIL=admin@example.com
     *   SEED_ADMIN_PASSWORD=Password@99@
     *
     * Without SEED_ADMIN_PASSWORD the account gets the default dashboard
     * password Password@99@ — change it after the first login.
     * Re-running the seeder never resets an existing password unless
     * SEED_ADMIN_PASSWORD is explicitly set in the environment.
     */
    public function run(): void
    {
        $email = env('SEED_ADMIN_EMAIL', 'admin@example.com');
        $password = env('SEED_ADMIN_PASSWORD');
        $password = ($password === '' || $password === null) ? null : $password;

        $user = User::query()->firstOrNew(['email' => $email]);
        $isNew = ! $user->exists;

        $user->name = env('SEED_ADMIN_NAME', 'Admin');
        $user->email_verified_at = now();

        if ($isNew || $password !== null) {
            $user->password = $password ?? 'Password@99@';
        }

        $user->save();
    }
}
