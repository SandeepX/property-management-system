<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsRoleAccounts;
use Illuminate\Database\Seeder;

class ManagerLoginSeeder extends Seeder
{
    use SeedsRoleAccounts;

    /**
     * Seed the Manager login accounts (manager@incognito.test and manager2@incognito.test).
     */
    public function run(): void
    {
        $this->ensureDemoLocations();

        $bagmati = $this->requireId('provinces', ['province_name' => 'Bagmati Province']);
        $gandaki = $this->requireId('provinces', ['province_name' => 'Gandaki Province']);
        $kathmandu = $this->requireId('districts', ['district_name' => 'Kathmandu']);
        $kaski = $this->requireId('districts', ['district_name' => 'Kaski']);

        $accounts = [
            [
                'title' => 'Mr.',
                'name' => 'Aarav Sharma',
                'email' => 'manager@incognito.test',
                'personal_info' => 'Senior property manager with 10 years of real estate experience.',
                'address' => 'Baneshwor, Kathmandu',
                'phone' => '01-4781234',
                'mobile' => '9801111111',
                'user_image' => 'ai-user-aarav.jpg',
                'legacy_user_image' => 'team-2_1564739316.jpg',
                'province_id' => $bagmati,
                'district_id' => $kathmandu,
                'municipality_id' => $this->requireId('municipals', ['municipal_name' => 'Kathmandu Metropolitan City']),
                'manager_status' => 'yes',
            ],
            [
                'title' => 'Ms.',
                'name' => 'Sita Gurung',
                'email' => 'manager2@incognito.test',
                'personal_info' => 'Property manager focused on residential rentals in Pokhara and Kathmandu.',
                'address' => 'Lakeside, Pokhara',
                'phone' => '061-456789',
                'mobile' => '9802222222',
                'user_image' => 'ai-user-sita.jpg',
                'legacy_user_image' => 'team-3_1567064682.jpg',
                'province_id' => $gandaki,
                'district_id' => $kaski,
                'municipality_id' => $this->requireId('municipals', ['municipal_name' => 'Pokhara Metropolitan City']),
                'manager_status' => 'yes',
            ],
        ];

        foreach ($accounts as $account) {
            $this->seedRoleAccount('Manager', $account);
        }
    }
}
