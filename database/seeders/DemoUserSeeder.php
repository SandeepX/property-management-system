<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DemoUserSeeder extends Seeder
{
    public const DEMO_PASSWORD = 'password123';

    /**
     * Seed demo accounts for every canonical role.
     *
     * Kept as a convenience wrapper; role-specific seeders can also be run
     * individually (AdminLoginSeeder, ManagerLoginSeeder, UserLoginSeeder,
     * BloggerLoginSeeder).
     */
    public function run(): void
    {
        $this->call([
            AdminLoginSeeder::class,
            ManagerLoginSeeder::class,
            UserLoginSeeder::class,
            BloggerLoginSeeder::class,
        ]);
    }
}
