<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsRoleAccounts;
use Illuminate\Database\Seeder;

class BloggerLoginSeeder extends Seeder
{
    use SeedsRoleAccounts;

    /**
     * Seed the Blogger login account (blogger@incognito.test / password123).
     */
    public function run(): void
    {
        $this->ensureDemoLocations();

        $bagmati = $this->requireId('provinces', ['province_name' => 'Bagmati Province']);
        $bhaktapur = $this->requireId('districts', ['district_name' => 'Bhaktapur']);

        $this->seedRoleAccount('Blogger', [
            'title' => 'Ms.',
            'name' => 'Nisha Karki',
            'email' => 'blogger@incognito.test',
            'personal_info' => 'Real estate writer covering market trends and home buying tips.',
            'address' => 'Durbar Square, Bhaktapur',
            'phone' => '01-6612345',
            'mobile' => '9805555555',
            'user_image' => 'ai-user-nisha.jpg',
            'legacy_user_image' => 'user_1567418013.jpg',
            'province_id' => $bagmati,
            'district_id' => $bhaktapur,
            'municipality_id' => $this->requireId('municipals', ['municipal_name' => 'Bhaktapur Municipality']),
            'manager_status' => 'no',
        ]);
    }
}
