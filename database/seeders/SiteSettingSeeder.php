<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (DB::table('site_settings')->exists()) {
            return;
        }

        DB::table('site_settings')->insert([
            'site_title' => 'Real Estate',
            'site_subtitle' => 'real estate',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
