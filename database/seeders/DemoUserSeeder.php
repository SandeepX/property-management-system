<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DemoUserSeeder extends Seeder
{
    public const DEMO_PASSWORD = 'password123';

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
