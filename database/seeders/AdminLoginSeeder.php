<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsRoleAccounts;
use Illuminate\Database\Seeder;

class AdminLoginSeeder extends Seeder
{
    use SeedsRoleAccounts;

    /**
     * Seed the Super Admin login account (admin@incognito.test / password123).
     */
    public function run(): void
    {
        $this->ensureDemoLocations();

        $bagmati = $this->requireId('provinces', ['province_name' => 'Bagmati Province']);
        $kathmandu = $this->requireId('districts', ['district_name' => 'Kathmandu']);

        $this->seedRoleAccount('Super Admin', [
            'title' => 'Mr.',
            'name' => 'Incognito Admin',
            'email' => 'admin@incognito.test',
            'personal_info' => 'Platform administrator for Incognito.',
            'address' => 'Durbar Marg, Kathmandu',
            'phone' => '+977-1-4123456',
            'mobile' => '+977-9800000000',
            'user_image' => 'ai-user-admin.jpg',
            'legacy_user_image' => 'user_1562587229.jpg',
            'province_id' => $bagmati,
            'district_id' => $kathmandu,
            'municipality_id' => $this->requireId('municipals', ['municipal_name' => 'Kathmandu Metropolitan City']),
            'manager_status' => 'no',
        ]);
    }
}
