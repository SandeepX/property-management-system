<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeamCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Board Members',
                'slug' => 'board-members',
                'status' => 1,
            ],
            [
                'name' => 'Technical Members',
                'slug' => 'technical-members',
                'status' => 1,
            ],
        ];

        foreach ($categories as $category) {
            if (DB::table('team_categories')->where('slug', $category['slug'])->exists()) {
                continue;
            }

            DB::table('team_categories')->insert([
                'name' => $category['name'],
                'slug' => $category['slug'],
                'status' => $category['status'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
