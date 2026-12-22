<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsDemoData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoBlogSeeder extends Seeder
{
    use SeedsDemoData;

    /**
     * Seed demo blog categories, tags, posts, tag relationships, and reviews.
     */
    public function run(): void
    {
        $categories = [
            'Market Insights' => 'Market trends and neighbourhood insights across Nepal.',
            'Buying Guide' => 'Practical advice for first-time and experienced buyers.',
            'Home Improvement' => 'Ideas for maintaining and improving your property.',
            'Investment Tips' => 'Strategies for building long-term property wealth.',
        ];

        $categoryIds = [];

        foreach ($categories as $title => $description) {
            $categoryIds[$title] = $this->firstOrCreateId(
                'blog_categories',
                ['title' => $title],
                [
                    'slug' => Str::slug($title),
                    'description' => $description,
                    'status' => 1,
                ]
            );
        }

        $tags = [
            'Kathmandu' => 'Properties and news from the Kathmandu Valley.',
            'Apartment' => 'Apartment living and buying tips.',
            'Investment' => 'Real estate investment advice.',
            'Interior' => 'Home design and interior inspiration.',
            'Rental' => 'Renting, landlords, and tenant guidance.',
            'Land' => 'Land buying, plotting, and registration.',
        ];

        $tagIds = [];

        foreach ($tags as $title => $description) {
            $tagIds[$title] = $this->firstOrCreateId(
                'blog_tags',
                ['title' => $title],
                [
                    'slug' => Str::slug($title),
                    'description' => $description,
                    'status' => 1,
                ]
            );
        }

        $userIds = DB::table('users')->pluck('id', 'email');

        $blogs = [
            [
                'title' => 'Why Kathmandu Real Estate Remains a Smart Investment',
                'slug' => 'why-kathmandu-real-estate-remains-a-smart-investment',
                'category' => 'Market Insights',
                'subtitle' => 'Steady demand and growing infrastructure continue to support property values.',
                'author' => 'Nisha Karki',
                'blog_image' => 'blog-1_1567064024.jpg',
                'isPublished' => 1,
                'tags' => ['Kathmandu', 'Investment', 'Land'],
                'description' => '<p>Kathmandu Valley continues to attract families, students, and businesses, keeping demand for well-located homes strong. Infrastructure projects and expanding commercial hubs have further supported long-term property values.</p><p>Buyers should focus on clear documentation, road access, and neighbourhood amenities when evaluating an investment.</p>',
                'reviews' => [
                    ['user' => 'user@incognito.test', 'message' => 'Helpful overview for first-time investors.', 'rating' => 5],
                    ['user' => 'user2@incognito.test', 'message' => 'Good points about checking documentation.', 'rating' => 4],
                ],
            ],
            [
                'title' => 'A First-Time Buyer\'s Guide to Apartments in Lalitpur',
                'slug' => 'first-time-buyers-guide-apartments-lalitpur',
                'category' => 'Buying Guide',
                'subtitle' => 'Budgeting, paperwork, and what to inspect before you commit.',
                'author' => 'Nisha Karki',
                'blog_image' => 'blog-2_1568181439.jpg',
                'isPublished' => 1,
                'tags' => ['Apartment', 'Investment'],
                'description' => '<p>Buying your first apartment is an exciting milestone. Start by setting a realistic budget that includes registration costs, furnishing, and maintenance charges.</p><p>Inspect the building structure, water supply, parking, and ownership documents before signing any agreement.</p>',
                'reviews' => [
                    ['user' => 'manager@incognito.test', 'message' => 'Clear and practical checklist.', 'rating' => 5],
                ],
            ],
            [
                'title' => '5 Ways to Prepare Your Home for Monsoon Season',
                'slug' => '5-ways-to-prepare-your-home-for-monsoon-season',
                'category' => 'Home Improvement',
                'subtitle' => 'Simple maintenance steps to protect your property during heavy rain.',
                'author' => 'Nisha Karki',
                'blog_image' => 'city-offer1_1567319584.jpg',
                'isPublished' => 1,
                'tags' => ['Interior', 'Kathmandu'],
                'description' => '<p>Monsoon brings welcome rain but can also expose drainage and waterproofing problems. Clean gutters, check terrace drainage, and inspect windows and doors for leaks.</p><p>Schedule electrical checks and keep important documents in a dry, safe place.</p>',
                'reviews' => [
                    ['user' => 'user@incognito.test', 'message' => 'Timely tips for the rainy season.', 'rating' => 4],
                ],
            ],
            [
                'title' => 'Understanding Land Registration and Lal Purja in Nepal',
                'slug' => 'understanding-land-registration-and-lal-purja-in-nepal',
                'category' => 'Buying Guide',
                'subtitle' => 'What buyers should verify before purchasing land.',
                'author' => 'Nisha Karki',
                'blog_image' => 'md-property-2_1567069294.jpg',
                'isPublished' => 1,
                'tags' => ['Land', 'Investment'],
                'description' => '<p>Land ownership in Nepal is recorded through the Lal Purja and supported by cadastral maps such as the Ghar Naksa and Trace Naksa.</p><p>Always verify the seller\'s identity, plot boundaries, tax receipts, and encumbrances at the land revenue office before making a payment.</p>',
                'reviews' => [
                    ['user' => 'user2@incognito.test', 'message' => 'Very useful summary of the documents.', 'rating' => 5],
                    ['user' => 'blogger@incognito.test', 'message' => 'Essential reading for land buyers.', 'rating' => 5],
                ],
            ],
            [
                'title' => 'Rental Yield Trends in Pokhara',
                'slug' => 'rental-yield-trends-in-pokhara',
                'category' => 'Investment Tips',
                'subtitle' => 'Tourism and remote work are shaping rental demand in the lakeside city.',
                'author' => 'Nisha Karki',
                'blog_image' => 'Crop525x350_1567318076.jpeg',
                'isPublished' => 1,
                'tags' => ['Rental', 'Investment'],
                'description' => '<p>Pokhara\'s rental market has benefited from steady tourism and growing interest from remote workers. Apartments and furnished homes near Lakeside continue to see healthy demand.</p><p>Investors should factor in seasonal occupancy and maintenance costs when estimating returns.</p>',
                'reviews' => [],
            ],
            [
                'title' => 'Questions to Ask Before Renting an Office Space',
                'slug' => 'questions-to-ask-before-renting-an-office-space',
                'category' => 'Market Insights',
                'subtitle' => 'A practical checklist for growing teams.',
                'author' => 'Nisha Karki',
                'blog_image' => 'blog-1_1567064024.jpg',
                'isPublished' => 0,
                'tags' => ['Rental', 'Investment'],
                'description' => '<p>Before signing an office lease, confirm the rent escalation clause, parking allocation, backup power, and permitted use of the space.</p><p>Also check internet connectivity options and building access hours for your team.</p>',
                'reviews' => [],
            ],
        ];

        $blogIds = [];

        foreach ($blogs as $blog) {
            $blogId = $this->firstOrCreateId(
                'blogs',
                ['slug' => $blog['slug']],
                [
                    'title' => $blog['title'],
                    'category_id' => $categoryIds[$blog['category']],
                    'subtitle' => $blog['subtitle'],
                    'author' => $blog['author'],
                    'blog_image' => $blog['blog_image'],
                    'description' => $blog['description'],
                    'isPublished' => $blog['isPublished'],
                ]
            );

            $blogIds[$blog['slug']] = $blogId;

            $pivotRows = [];
            foreach ($blog['tags'] as $tagTitle) {
                $pivotRows[] = [
                    'blog_id' => $blogId,
                    'tag_id' => $tagIds[$tagTitle],
                ];
            }
            $this->insertOrIgnoreWithTimestamps('blogs-tags', $pivotRows);

            foreach ($blog['reviews'] as $review) {
                $this->insertIfMissing(
                    'blog_reviews',
                    [
                        'blog_id' => $blogId,
                        'user_id' => $userIds[$review['user']],
                        'client_message' => $review['message'],
                    ],
                    [
                        'client_rating' => $review['rating'],
                        'status' => 1,
                    ]
                );
            }
        }
    }
}
