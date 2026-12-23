<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);
        $this->call(SiteSettingSeeder::class);
        $this->call(AboutUsSeeder::class);
        $this->call(TeamCategorySeeder::class);

        $this->call(DemoLocationSeeder::class);
        $this->call(DemoPropertyTaxonomySeeder::class);
        $this->call(AdminLoginSeeder::class);
        $this->call(ManagerLoginSeeder::class);
        $this->call(UserLoginSeeder::class);
        $this->call(BloggerLoginSeeder::class);
        $this->call(DemoTeamSeeder::class);
        $this->call(DemoPropertySeeder::class);
        $this->call(DemoBlogSeeder::class);
        $this->call(DemoContentSeeder::class);
        $this->call(DemoEngagementSeeder::class);
        $this->call(DemoNotificationSeeder::class);
    }
}
