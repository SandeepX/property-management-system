<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsRoleAccounts;
use Illuminate\Database\Seeder;

class UserLoginSeeder extends Seeder
{
    use SeedsRoleAccounts;

    /**
     * Seed the owner (User role) login accounts (user@incognito.test and user2@incognito.test).
     */
    public function run(): void
    {
        $this->ensureDemoLocations();

        $bagmati = $this->requireId('provinces', ['province_name' => 'Bagmati Province']);
        $gandaki = $this->requireId('provinces', ['province_name' => 'Gandaki Province']);
        $lalitpur = $this->requireId('districts', ['district_name' => 'Lalitpur']);
        $kaski = $this->requireId('districts', ['district_name' => 'Kaski']);

        $accounts = [
            [
                'title' => 'Mr.',
                'name' => 'Ramesh Adhikari',
                'email' => 'user@incognito.test',
                'personal_info' => 'Property owner listing homes and land across Kathmandu Valley.',
                'address' => 'Jhamsikhel, Lalitpur',
                'phone' => '01-5523456',
                'mobile' => '9803333333',
                'user_image' => 'ai-user-ramesh.jpg',
                'legacy_user_image' => 'user_1564739374.jpg',
                'province_id' => $bagmati,
                'district_id' => $lalitpur,
                'municipality_id' => $this->requireId('municipals', ['municipal_name' => 'Lalitpur Metropolitan City']),
                'manager_status' => 'no',
            ],
            [
                'title' => 'Ms.',
                'name' => 'Maya Thapa',
                'email' => 'user2@incognito.test',
                'personal_info' => 'Property owner and investor in residential and commercial spaces.',
                'address' => 'Lakeside, Pokhara',
                'phone' => '061-532109',
                'mobile' => '9804444444',
                'user_image' => 'ai-user-maya.jpg',
                'legacy_user_image' => 'team-4_1567063616.jpg',
                'province_id' => $gandaki,
                'district_id' => $kaski,
                'municipality_id' => $this->requireId('municipals', ['municipal_name' => 'Pokhara Metropolitan City']),
                'manager_status' => 'no',
            ],
        ];

        foreach ($accounts as $account) {
            $this->seedRoleAccount('User', $account);
        }
    }
}
