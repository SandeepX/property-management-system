<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsDemoData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoTeamSeeder extends Seeder
{
    use SeedsDemoData;

    /**
     * Seed demo team designations and board / technical team members.
     */
    public function run(): void
    {
        $designations = [
            ['Managing Director', 1, 'Leads the company vision and long-term growth.'],
            ['Chief Executive Officer', 2, 'Oversees daily operations and client relationships.'],
            ['Board Advisor', 3, 'Provides strategic guidance to the board.'],
            ['Head of Engineering', 4, 'Leads technical delivery and property inspections.'],
            ['Senior Property Consultant', 5, 'Advises clients on buying, selling, and renting.'],
            ['Marketing Manager', 6, 'Drives brand awareness and property marketing.'],
        ];

        $designationIds = [];

        foreach ($designations as [$title, $order, $description]) {
            $designationIds[$title] = $this->firstOrCreateId(
                'team_designations',
                ['title' => $title],
                [
                    'slug' => str($title)->slug()->toString(),
                    'description' => $description,
                    'sorting_order' => $order,
                    'status' => 1,
                ]
            );
        }

        $boardCategoryId = $this->requireId('team_categories', ['slug' => 'board-members']);
        $technicalCategoryId = $this->requireId('team_categories', ['slug' => 'technical-members']);

        $members = [
            [
                'name' => 'Prakash Shrestha',
                'category_id' => $boardCategoryId,
                'designation' => 'Managing Director',
                'image' => 'ai-team-prakash.jpg',
                'legacy_image' => 'team-1_1568015709.jpg',
                'message' => 'Building trust in every property transaction across Nepal.',
            ],
            [
                'name' => 'Sunita Maharjan',
                'category_id' => $boardCategoryId,
                'designation' => 'Chief Executive Officer',
                'image' => 'ai-team-sunita.jpg',
                'legacy_image' => 'team-2_1564739316.jpg',
                'message' => 'Making property discovery simple, transparent, and reliable.',
            ],
            [
                'name' => 'Deepak Joshi',
                'category_id' => $boardCategoryId,
                'designation' => 'Board Advisor',
                'image' => 'ai-team-deepak.jpg',
                'legacy_image' => 'team-3_1567064682.jpg',
                'message' => 'Guiding responsible growth in the real estate market.',
            ],
            [
                'name' => 'Anish K.C.',
                'category_id' => $technicalCategoryId,
                'designation' => 'Head of Engineering',
                'image' => 'ai-team-anish.jpg',
                'legacy_image' => 'team-4_1567063616.jpg',
                'message' => 'Ensuring every listed property meets our verification standards.',
            ],
            [
                'name' => 'Rojina Rai',
                'category_id' => $technicalCategoryId,
                'designation' => 'Senior Property Consultant',
                'image' => 'ai-team-rojina.jpg',
                'legacy_image' => 'testimonial-user3_1567064376.jpg',
                'message' => 'Helping buyers find homes that fit their budget and lifestyle.',
            ],
            [
                'name' => 'Suman Bhattarai',
                'category_id' => $technicalCategoryId,
                'designation' => 'Marketing Manager',
                'image' => 'ai-team-suman.jpg',
                'legacy_image' => 'user_1562587229.jpg',
                'message' => 'Sharing the best properties with the right audience.',
            ],
        ];

        foreach ($members as $member) {
            $designationId = $designationIds[$member['designation']];
            $legacyImage = $member['legacy_image'] ?? null;

            $memberId = $this->firstOrCreateId(
                'team_members',
                [
                    'name' => $member['name'],
                    'category_id' => $member['category_id'],
                ],
                [
                    'designation_id' => $designationId,
                    'image' => $member['image'],
                    'facebook' => 'https://www.facebook.com/incognito',
                    'linkedin' => 'https://www.linkedin.com/company/incognito',
                    'instagram' => 'https://www.instagram.com/incognito',
                    'message' => $member['message'],
                    'status' => 1,
                ]
            );

            if ($legacyImage !== null) {
                DB::table('team_members')
                    ->where('id', $memberId)
                    ->where('image', $legacyImage)
                    ->update(['image' => $member['image']]);
            }
        }
    }
}
