<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsDemoData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoPropertyTaxonomySeeder extends Seeder
{
    use SeedsDemoData;

    /**
     * Seed demo property features, categories, subcategories, and sale statuses.
     */
    public function run(): void
    {
        $features = [
            ['Parking', 'Dedicated car and bike parking space.'],
            ['Garden', 'Private garden or landscaped green area.'],
            ['Swimming Pool', 'Shared or private swimming pool access.'],
            ['Balcony', 'Outdoor balcony with fresh air and views.'],
            ['24/7 Security', 'Round-the-clock security personnel and monitoring.'],
            ['Elevator', 'Building lift for easy access to upper floors.'],
            ['Furnished', 'Fully or semi-furnished interiors included.'],
            ['Water Supply', 'Reliable municipal and filtered water supply.'],
        ];

        foreach ($features as [$title, $description]) {
            $this->firstOrCreateId(
                'property_features',
                ['title' => $title],
                [
                    'slug' => Str::slug($title),
                    'description' => $description,
                ]
            );
        }

        $categories = [
            'Residential' => [
                'description' => 'Apartments, houses, and bungalows for living.',
                'subcategories' => ['Apartment', 'Bungalow', 'House'],
            ],
            'Commercial' => [
                'description' => 'Office spaces, shops, and business properties.',
                'subcategories' => ['Office Space', 'Shop'],
            ],
            'Land' => [
                'description' => 'Residential and commercial plots for development.',
                'subcategories' => ['Residential Plot', 'Commercial Plot'],
            ],
        ];

        $categoryIds = [];
        $subcategoryIds = [];

        foreach ($categories as $name => $category) {
            $categoryIds[$name] = $this->firstOrCreateId(
                'property_categories',
                ['name' => $name],
                [
                    'slug' => Str::slug($name),
                    'description' => $category['description'],
                    'status' => 1,
                ]
            );

            foreach ($category['subcategories'] as $subcategoryName) {
                $subcategoryIds[$subcategoryName] = $this->firstOrCreateId(
                    'property_sub_categories',
                    ['name' => $subcategoryName],
                    [
                        'slug' => Str::slug($subcategoryName),
                        'description' => 'Demo '.$subcategoryName.' listings.',
                        'status' => 1,
                    ]
                );
            }
        }

        foreach ($categories as $name => $category) {
            foreach ($category['subcategories'] as $subcategoryName) {
                $this->insertIfMissing(
                    'category_subcategory',
                    [
                        'category_id' => $categoryIds[$name],
                        'subcategory_id' => $subcategoryIds[$subcategoryName],
                    ]
                );
            }
        }

        $statuses = [
            'For Sale' => 'for-sale',
            'For Rent' => 'for-rent',
        ];

        foreach ($statuses as $title => $slug) {
            $this->firstOrCreateId(
                'property_statuses',
                ['title' => $title],
                ['slug' => $slug]
            );
        }
    }
}
