<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AboutUsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (DB::table('about_us')->exists()) {
            return;
        }

        DB::table('about_us')->insert([
            'title' => 'About Us',
            'ceo_message' => 'real estate',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
