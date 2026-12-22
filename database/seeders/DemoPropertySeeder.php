<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsDemoData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoPropertySeeder extends Seeder
{
    use SeedsDemoData;

    /**
     * Seed demo properties with galleries, addresses, owner details, floors,
     * documents, features, and reviews.
     */
    public function run(): void
    {
        $this->upgradeLegacyImages();

        $userIds = DB::table('users')->pluck('id', 'email');
        $categoryIds = DB::table('property_categories')->pluck('id', 'name');
        $subCategoryIds = DB::table('property_sub_categories')->pluck('id', 'name');
        $statusIds = DB::table('property_statuses')->pluck('id', 'title');
        $featureIds = DB::table('property_features')->pluck('id', 'title');

        $properties = [
            [
                'property_id' => 'INC-1001',
                'title' => 'Lakeside Modern Villa',
                'slug' => 'lakeside-modern-villa',
                'category' => 'Residential',
                'subcategory' => 'Bungalow',
                'status' => 'For Sale',
                'description' => '<p>A beautifully designed modern villa just minutes from Phewa Lake in Pokhara. The home features open-plan living spaces, large windows, and a private landscaped garden perfect for families.</p><p>The property includes a covered parking area, solar water heating, and a spacious terrace with mountain views.</p>',
                'price' => 18500000,
                'price_postfix' => 'Total',
                'area_size' => 2450,
                'area_size_postfix' => 'Sq. Ft.',
                'lot_size' => 4356,
                'lot_size_postfix' => 'Sq. Ft.',
                'bedrooms' => 4,
                'bathrooms' => 3,
                'garages' => 2,
                'year_built' => '2021',
                'featured_image' => '011ff43ba5669b3b.jpg',
                'additional_features' => ['Modular Kitchen', 'Solar Water Heater', 'Terrace Garden'],
                'features' => ['Parking', 'Garden', 'Balcony', '24/7 Security', 'Water Supply'],
                'view_count' => 245,
                'verify_status' => 'verified',
                'feature_status' => 'featured',
                'owner' => 'user@incognito.test',
                'manager' => 'manager@incognito.test',
                'manager_approved' => true,
                'address' => 'Lakeside Marg, Pokhara-6',
                'province' => 'Gandaki Province',
                'district' => 'Kaski',
                'municipal' => 'Pokhara Metropolitan City',
                'latitude' => '28.2096000',
                'longitude' => '83.9856000',
                'gallery' => ['8d5ceab4fc531bcf.jpg', '504202676ded3f95.jpg'],
                'yt_url' => 'aqz-KE-bpKQ',
                'yt_title' => 'Lakeside Modern Villa Walkthrough',
                'reviews' => [
                    ['user' => 'user2@incognito.test', 'message' => 'Lovely location and a very well-maintained villa.', 'rating' => 5],
                    ['user' => 'blogger@incognito.test', 'message' => 'Great natural light and a peaceful neighbourhood.', 'rating' => 4],
                ],
            ],
            [
                'property_id' => 'INC-1002',
                'title' => 'Baneshwor Family Apartment',
                'slug' => 'baneshwor-family-apartment',
                'category' => 'Residential',
                'subcategory' => 'Apartment',
                'status' => 'For Sale',
                'description' => '<p>A bright and spacious family apartment in the heart of New Baneshwor with easy access to schools, hospitals, and public transport.</p><p>The apartment offers three bedrooms, a modern kitchen, dedicated parking, and 24/7 building security.</p>',
                'price' => 12500000,
                'price_postfix' => 'Total',
                'area_size' => 1680,
                'area_size_postfix' => 'Sq. Ft.',
                'lot_size' => null,
                'lot_size_postfix' => null,
                'bedrooms' => 3,
                'bathrooms' => 2,
                'garages' => 1,
                'year_built' => '2019',
                'featured_image' => 'incognito-property-baneshwor-apartment.jpg',
                'additional_features' => ['Lift', 'CCTV', 'Reserve Parking'],
                'features' => ['Parking', 'Balcony', '24/7 Security', 'Elevator', 'Water Supply'],
                'view_count' => 190,
                'verify_status' => 'verified',
                'feature_status' => 'featured',
                'owner' => 'user2@incognito.test',
                'manager' => 'manager2@incognito.test',
                'manager_approved' => true,
                'address' => 'New Baneshwor, Kathmandu-10',
                'province' => 'Bagmati Province',
                'district' => 'Kathmandu',
                'municipal' => 'Kathmandu Metropolitan City',
                'latitude' => '27.6915000',
                'longitude' => '85.3420000',
                'gallery' => ['136b8ca191571d43.jpg', '25b403683c87c5a4.jpg'],
                'yt_url' => null,
                'yt_title' => null,
                'reviews' => [
                    ['user' => 'user@incognito.test', 'message' => 'Well connected and close to everything we need.', 'rating' => 5],
                    ['user' => 'blogger@incognito.test', 'message' => 'Good value for a family-sized apartment in Kathmandu.', 'rating' => 4],
                ],
            ],
            [
                'property_id' => 'INC-1003',
                'title' => 'Pokhara View Bungalow',
                'slug' => 'pokhara-view-bungalow',
                'category' => 'Residential',
                'subcategory' => 'Bungalow',
                'status' => 'For Sale',
                'description' => '<p>Wake up to Annapurna views from this charming bungalow in a quiet Pokhara neighbourhood. The single-storey layout includes a private courtyard and mature garden.</p><p>Ideal as a family home or holiday retreat, with plenty of space for outdoor dining and entertaining.</p>',
                'price' => 14900000,
                'price_postfix' => 'Total',
                'area_size' => 2100,
                'area_size_postfix' => 'Sq. Ft.',
                'lot_size' => 3920,
                'lot_size_postfix' => 'Sq. Ft.',
                'bedrooms' => 3,
                'bathrooms' => 2,
                'garages' => 1,
                'year_built' => '2018',
                'featured_image' => 'incognito-property-pokhara-bungalow.jpg',
                'additional_features' => ['Courtyard', 'Outdoor Kitchen', 'Mountain View'],
                'features' => ['Parking', 'Garden', 'Balcony', 'Water Supply'],
                'view_count' => 160,
                'verify_status' => 'verified',
                'feature_status' => 'featured',
                'owner' => 'user@incognito.test',
                'manager' => null,
                'manager_approved' => false,
                'address' => 'Bagar, Pokhara-8',
                'province' => 'Gandaki Province',
                'district' => 'Kaski',
                'municipal' => 'Pokhara Metropolitan City',
                'latitude' => '28.2378000',
                'longitude' => '83.9890000',
                'gallery' => ['390b9e3475612829.jpg', '4267d62f3dac7d3b.jpg'],
                'yt_url' => 'aqz-KE-bpKQ',
                'yt_title' => 'Pokhara View Bungalow Tour',
                'reviews' => [
                    ['user' => 'user2@incognito.test', 'message' => 'The mountain views are even better in person.', 'rating' => 5],
                ],
            ],
            [
                'property_id' => 'INC-1004',
                'title' => 'Thamel Commercial Complex',
                'slug' => 'thamel-commercial-complex',
                'category' => 'Commercial',
                'subcategory' => 'Office Space',
                'status' => 'For Rent',
                'description' => '<p>Prime office space available for rent in the bustling Thamel business district. The floor plate is suitable for agencies, travel companies, or professional services.</p><p>Includes lift access, backup power, and secure after-hours entry.</p>',
                'price' => 180000,
                'price_postfix' => 'per month',
                'area_size' => 3200,
                'area_size_postfix' => 'Sq. Ft.',
                'lot_size' => null,
                'lot_size_postfix' => null,
                'bedrooms' => 0,
                'bathrooms' => 3,
                'garages' => 1,
                'year_built' => '2017',
                'featured_image' => '136b8ca191571d43.jpg',
                'additional_features' => ['Backup Generator', 'Meeting Rooms', 'Reception Area'],
                'features' => ['Parking', '24/7 Security', 'Elevator', 'Water Supply'],
                'view_count' => 140,
                'verify_status' => 'verified',
                'feature_status' => 'featured',
                'owner' => 'user2@incognito.test',
                'manager' => 'manager@incognito.test',
                'manager_approved' => true,
                'address' => 'Thamel Marg, Kathmandu-26',
                'province' => 'Bagmati Province',
                'district' => 'Kathmandu',
                'municipal' => 'Kathmandu Metropolitan City',
                'latitude' => '27.7154000',
                'longitude' => '85.3123000',
                'gallery' => ['4a7ef3221966c591.jpg', '504202676ded3f95.jpg'],
                'yt_url' => null,
                'yt_title' => null,
                'reviews' => [
                    ['user' => 'user@incognito.test', 'message' => 'Excellent location for a growing business.', 'rating' => 5],
                ],
            ],
            [
                'property_id' => 'INC-1005',
                'title' => 'Lalitpur Garden House',
                'slug' => 'lalitpur-garden-house',
                'category' => 'Residential',
                'subcategory' => 'House',
                'status' => 'For Sale',
                'description' => '<p>A peaceful family house with a private garden in Jhamsikhel, one of Lalitpur\'s most sought-after neighbourhoods. The property offers generous living areas across two floors.</p><p>Close to international schools, cafes, and the Ring Road for convenient commuting.</p>',
                'price' => 16800000,
                'price_postfix' => 'Total',
                'area_size' => 2300,
                'area_size_postfix' => 'Sq. Ft.',
                'lot_size' => 3600,
                'lot_size_postfix' => 'Sq. Ft.',
                'bedrooms' => 4,
                'bathrooms' => 3,
                'garages' => 1,
                'year_built' => '2020',
                'featured_image' => '25b403683c87c5a4.jpg',
                'additional_features' => ['Private Garden', 'Study Room', 'Storage Room'],
                'features' => ['Parking', 'Garden', 'Balcony', 'Water Supply'],
                'view_count' => 85,
                'verify_status' => 'verified',
                'feature_status' => 'unfeatured',
                'owner' => 'user@incognito.test',
                'manager' => 'manager2@incognito.test',
                'manager_approved' => false,
                'address' => 'Jhamsikhel, Lalitpur-3',
                'province' => 'Bagmati Province',
                'district' => 'Lalitpur',
                'municipal' => 'Lalitpur Metropolitan City',
                'latitude' => '27.6738000',
                'longitude' => '85.3077000',
                'gallery' => ['7434b26aa98878ca.jpg', '8a4525e3c2b9b472.jpg'],
                'yt_url' => null,
                'yt_title' => null,
                'reviews' => [
                    ['user' => 'user2@incognito.test', 'message' => 'A calm street and a lovely garden.', 'rating' => 4],
                ],
            ],
            [
                'property_id' => 'INC-1006',
                'title' => 'Butwal Corner Shop',
                'slug' => 'butwal-corner-shop',
                'category' => 'Commercial',
                'subcategory' => 'Shop',
                'status' => 'For Rent',
                'description' => '<p>Well-positioned corner shop available for rent on a busy main road in Butwal. High footfall makes it ideal for retail, food, or service businesses.</p><p>The unit has a wide frontage, roller shutter, and a small storage area at the rear.</p>',
                'price' => 45000,
                'price_postfix' => 'per month',
                'area_size' => 750,
                'area_size_postfix' => 'Sq. Ft.',
                'lot_size' => null,
                'lot_size_postfix' => null,
                'bedrooms' => 0,
                'bathrooms' => 1,
                'garages' => 0,
                'year_built' => '2016',
                'featured_image' => '390b9e3475612829.jpg',
                'additional_features' => ['Roller Shutter', 'Rear Storage', 'Main Road Frontage'],
                'features' => ['Parking', '24/7 Security', 'Water Supply'],
                'view_count' => 65,
                'verify_status' => 'verified',
                'feature_status' => 'pending',
                'owner' => 'user2@incognito.test',
                'manager' => 'manager2@incognito.test',
                'manager_approved' => true,
                'address' => 'Traffic Chowk, Butwal-8',
                'province' => 'Lumbini Province',
                'district' => 'Rupandehi',
                'municipal' => 'Butwal Sub-Metropolitan City',
                'latitude' => '27.7000000',
                'longitude' => '83.4500000',
                'gallery' => ['8d1caefe05a269ff.jpg', '8d5ceab4fc531bcf.jpg'],
                'yt_url' => null,
                'yt_title' => null,
                'reviews' => [],
            ],
            [
                'property_id' => 'INC-1007',
                'title' => 'Bhaktapur Residential Plot',
                'slug' => 'bhaktapur-residential-plot',
                'category' => 'Land',
                'subcategory' => 'Residential Plot',
                'status' => 'For Sale',
                'description' => '<p>A flat, east-facing residential plot in a developing area of Bhaktapur with road access on two sides. Suitable for a family home or small apartment building.</p><p>Water and electricity connections are available nearby, and the plot has clear documentation.</p>',
                'price' => 7200000,
                'price_postfix' => 'Total',
                'area_size' => 0,
                'area_size_postfix' => 'Sq. Ft.',
                'lot_size' => 2900,
                'lot_size_postfix' => 'Sq. Ft.',
                'bedrooms' => 0,
                'bathrooms' => 0,
                'garages' => 0,
                'year_built' => null,
                'featured_image' => '4267d62f3dac7d3b.jpg',
                'additional_features' => ['Two-Side Road', 'East Facing', 'Clear Title'],
                'features' => ['Water Supply'],
                'view_count' => 48,
                'verify_status' => 'verified',
                'feature_status' => 'unfeatured',
                'owner' => 'user@incognito.test',
                'manager' => 'manager@incognito.test',
                'manager_approved' => true,
                'address' => 'Suryabinayak, Bhaktapur-4',
                'province' => 'Bagmati Province',
                'district' => 'Bhaktapur',
                'municipal' => 'Bhaktapur Municipality',
                'latitude' => '27.6710000',
                'longitude' => '85.4298000',
                'gallery' => ['975621e778cd446b.jpg', 'Crop525x350_1567318076.jpeg'],
                'yt_url' => null,
                'yt_title' => null,
                'reviews' => [],
            ],
            [
                'property_id' => 'INC-1008',
                'title' => 'Biratnagar Commercial Plot',
                'slug' => 'biratnagar-commercial-plot',
                'category' => 'Land',
                'subcategory' => 'Commercial Plot',
                'status' => 'For Sale',
                'description' => '<p>A prime commercial plot near the main highway in Biratnagar, ideal for a showroom, warehouse, or mixed-use development.</p><p>The plot is level and has direct access from a wide blacktopped road.</p>',
                'price' => 9500000,
                'price_postfix' => 'Total',
                'area_size' => 0,
                'area_size_postfix' => 'Sq. Ft.',
                'lot_size' => 4356,
                'lot_size_postfix' => 'Sq. Ft.',
                'bedrooms' => 0,
                'bathrooms' => 0,
                'garages' => 0,
                'year_built' => null,
                'featured_image' => '4a7ef3221966c591.jpg',
                'additional_features' => ['Highway Access', 'Wide Frontage', 'Corner Plot'],
                'features' => ['Water Supply'],
                'view_count' => 30,
                'verify_status' => 'verified',
                'feature_status' => 'unfeatured',
                'owner' => 'user2@incognito.test',
                'manager' => null,
                'manager_approved' => false,
                'address' => 'Rani Path, Biratnagar-12',
                'province' => 'Koshi Province',
                'district' => 'Morang',
                'municipal' => 'Biratnagar Metropolitan City',
                'latitude' => '26.4525000',
                'longitude' => '87.2718000',
                'gallery' => ['975621e778cd446b.jpg', 'Crop525x350_1567318076.jpeg'],
                'yt_url' => null,
                'yt_title' => null,
                'reviews' => [],
            ],
            [
                'property_id' => 'INC-1009',
                'title' => 'Baluwatar Luxury Apartment',
                'slug' => 'baluwatar-luxury-apartment',
                'category' => 'Residential',
                'subcategory' => 'Apartment',
                'status' => 'For Rent',
                'description' => '<p>Fully furnished luxury apartment available for rent in Baluwatar with embassy-level security and a private balcony.</p><p>The apartment includes a modern kitchen, air conditioning, high-speed internet readiness, and dedicated parking.</p>',
                'price' => 85000,
                'price_postfix' => 'per month',
                'area_size' => 1950,
                'area_size_postfix' => 'Sq. Ft.',
                'lot_size' => null,
                'lot_size_postfix' => null,
                'bedrooms' => 3,
                'bathrooms' => 2,
                'garages' => 1,
                'year_built' => '2022',
                'featured_image' => '504202676ded3f95.jpg',
                'additional_features' => ['Air Conditioning', 'Fully Furnished', 'Balcony', 'Reserve Parking'],
                'features' => ['Parking', 'Balcony', '24/7 Security', 'Elevator', 'Furnished', 'Water Supply'],
                'view_count' => 320,
                'verify_status' => 'verified',
                'feature_status' => 'unfeatured',
                'owner' => 'user@incognito.test',
                'manager' => 'manager2@incognito.test',
                'manager_approved' => true,
                'address' => 'Baluwatar, Kathmandu-4',
                'province' => 'Bagmati Province',
                'district' => 'Kathmandu',
                'municipal' => 'Kathmandu Metropolitan City',
                'latitude' => '27.7350000',
                'longitude' => '85.3280000',
                'gallery' => ['390b9e3475612829.jpg', 'md-property-2_1567069294.jpg'],
                'yt_url' => 'aqz-KE-bpKQ',
                'yt_title' => 'Baluwatar Luxury Apartment Tour',
                'reviews' => [
                    ['user' => 'user2@incognito.test', 'message' => 'Very comfortable and secure building.', 'rating' => 5],
                    ['user' => 'blogger@incognito.test', 'message' => 'Great option for expatriates and executives.', 'rating' => 5],
                ],
            ],
            [
                'property_id' => 'INC-1010',
                'title' => 'Chabahil Duplex House',
                'slug' => 'chabahil-duplex-house',
                'category' => 'Residential',
                'subcategory' => 'House',
                'status' => 'For Sale',
                'description' => '<p>A newly built duplex house awaiting verification in Chabahil. The layout includes two self-contained floors with separate entrances, ideal for joint families.</p>',
                'price' => 19500000,
                'price_postfix' => 'Total',
                'area_size' => 2750,
                'area_size_postfix' => 'Sq. Ft.',
                'lot_size' => 3200,
                'lot_size_postfix' => 'Sq. Ft.',
                'bedrooms' => 5,
                'bathrooms' => 4,
                'garages' => 2,
                'year_built' => '2024',
                'featured_image' => '7434b26aa98878ca.jpg',
                'additional_features' => ['Separate Entrances', 'Modern Kitchen', 'Terrace Garden'],
                'features' => ['Parking', 'Balcony', 'Water Supply'],
                'view_count' => 10,
                'verify_status' => 'pending',
                'feature_status' => 'unfeatured',
                'owner' => 'user2@incognito.test',
                'manager' => null,
                'manager_approved' => false,
                'address' => 'Chabahil, Kathmandu-7',
                'province' => 'Bagmati Province',
                'district' => 'Kathmandu',
                'municipal' => 'Kathmandu Metropolitan City',
                'latitude' => '27.7172000',
                'longitude' => '85.3453000',
                'gallery' => ['8a4525e3c2b9b472.jpg', '8d1caefe05a269ff.jpg'],
                'yt_url' => null,
                'yt_title' => null,
                'reviews' => [],
            ],
            [
                'property_id' => 'INC-1011',
                'title' => 'Kirtipur Hillside Land',
                'slug' => 'kirtipur-hillside-land',
                'category' => 'Land',
                'subcategory' => 'Residential Plot',
                'status' => 'For Sale',
                'description' => '<p>A scenic hillside plot in Kirtipur with panoramic valley views, currently awaiting verification. The land is suitable for a private residence or boutique guest house.</p>',
                'price' => 6500000,
                'price_postfix' => 'Total',
                'area_size' => 0,
                'area_size_postfix' => 'Sq. Ft.',
                'lot_size' => 3480,
                'lot_size_postfix' => 'Sq. Ft.',
                'bedrooms' => 0,
                'bathrooms' => 0,
                'garages' => 0,
                'year_built' => null,
                'featured_image' => '8d5ceab4fc531bcf.jpg',
                'additional_features' => ['Valley View', 'Road Access', 'Clear Title'],
                'features' => ['Water Supply'],
                'view_count' => 5,
                'verify_status' => 'unverified',
                'feature_status' => 'unfeatured',
                'owner' => 'user@incognito.test',
                'manager' => null,
                'manager_approved' => false,
                'address' => 'Kirtipur-6, Kathmandu',
                'province' => 'Bagmati Province',
                'district' => 'Kathmandu',
                'municipal' => 'Kirtipur Municipality',
                'latitude' => '27.6796000',
                'longitude' => '85.2799000',
                'gallery' => ['975621e778cd446b.jpg', 'Crop525x350_1567318076.jpeg'],
                'yt_url' => null,
                'yt_title' => null,
                'reviews' => [],
            ],
        ];

        foreach ($properties as $index => $data) {
            $isVerified = $data['verify_status'] === 'verified';

            $propertyRowId = $this->firstOrCreateId(
                'properties',
                ['slug' => $data['slug']],
                [
                    'property_id' => $data['property_id'],
                    'title' => $data['title'],
                    'property_category_id' => $categoryIds[$data['category']],
                    'property_subcategory_id' => $subCategoryIds[$data['subcategory']],
                    'property_status_id' => $statusIds[$data['status']],
                    'status' => 1,
                    'description' => $data['description'],
                    'price' => $data['price'],
                    'price_postfix' => $data['price_postfix'],
                    'area_size' => $data['area_size'],
                    'area_size_postfix' => $data['area_size_postfix'],
                    'lot_size' => $data['lot_size'],
                    'lot_size_postfix' => $data['lot_size_postfix'],
                    'bedrooms' => $data['bedrooms'],
                    'bathrooms' => $data['bathrooms'],
                    'garages' => $data['garages'],
                    'year_built' => $data['year_built'],
                    'featured_image' => $data['featured_image'],
                    'additional_features' => json_encode($data['additional_features']),
                    'view_count' => $data['view_count'],
                    'verify_status' => $data['verify_status'],
                    'verified_at' => $isVerified ? now() : null,
                    'feature_status' => $data['feature_status'],
                    'front_face' => 'East',
                    'back_face' => 'West',
                ]
            );

            $featureRows = [];

            foreach ($data['features'] as $featureTitle) {
                $featureRows[] = [
                    'property_id' => $propertyRowId,
                    'feature_id' => $featureIds[$featureTitle],
                ];
            }

            $this->insertOrIgnoreWithTimestamps('property_propertyfeature', $featureRows);

            $galleryTitles = ['Living Area', 'Exterior View', 'Interior Detail'];

            foreach ($data['gallery'] as $galleryIndex => $image) {
                $this->insertIfMissing(
                    'property_galleries',
                    [
                        'property_id' => $propertyRowId,
                        'image' => $image,
                    ],
                    [
                        'title' => $galleryTitles[$galleryIndex] ?? 'Gallery Image',
                        'description' => 'Demo gallery image for '.$data['title'].'.',
                    ]
                );
            }

            $this->insertIfMissing(
                'property_addresses',
                ['property_id' => $propertyRowId],
                [
                    'address' => $data['address'],
                    'latitude' => $data['latitude'],
                    'longitude' => $data['longitude'],
                    'province_id' => $this->requireId('provinces', ['province_name' => $data['province']]),
                    'district_id' => $this->requireId('districts', ['district_name' => $data['district']]),
                    'municipality_id' => $this->requireId('municipals', ['municipal_name' => $data['municipal']]),
                ]
            );

            $ownerPhone = DB::table('users')->where('email', $data['owner'])->value('phone') ?? '+977-9800000000';
            $managerId = $data['manager'] ? $userIds[$data['manager']] : null;

            $this->insertIfMissing(
                'property_more_information',
                ['property_id' => $propertyRowId],
                [
                    'owner_name' => DB::table('users')->where('email', $data['owner'])->value('name') ?? 'Demo Owner',
                    'user_id' => $userIds[$data['owner']],
                    'owner_address' => $data['address'],
                    'owner_contact' => $ownerPhone,
                    'yt_url' => $data['yt_url'],
                    'yt_title' => $data['yt_title'],
                    'private_note' => 'Demo private note for '.$data['title'].'.',
                    'message' => 'Thank you for your interest in '.$data['title'].'. Please contact us to arrange a viewing.',
                    'manager_id' => $managerId,
                    'isApprovedManager' => $data['manager_approved'] ? 1 : 0,
                    'ref_owner_name_1' => 'Property Desk',
                    'ref_owner_phone_1' => '+977-9800000000',
                    'ref_owner_name_2' => 'Site Caretaker',
                    'ref_owner_phone_2' => '+977-9800000001',
                ]
            );

            if (! in_array($data['subcategory'], ['Residential Plot', 'Commercial Plot'], true)) {
                $this->insertFloorPlans($propertyRowId, $data, $index);
            }

            $this->insertDocumentRow($propertyRowId, $data, $index);

            foreach ($data['reviews'] as $review) {
                $this->insertIfMissing(
                    'property_reviews',
                    [
                        'property_id' => $propertyRowId,
                        'user_id' => $userIds[$review['user']],
                        'client_message' => $review['message'],
                    ],
                    [
                        'client_rating' => $review['rating'],
                        'status' => 0,
                    ]
                );
            }
        }
    }

    protected function insertFloorPlans(int $propertyId, array $data, int $index): void
    {
        $groundArea = max(1, (int) round($data['area_size'] * 0.6));
        $floors = [
            [
                'floor_title' => 'Ground Floor',
                'floor_description' => '<p>Open living and dining area with kitchen and guest bathroom.</p>',
                'floor_price' => (int) round($data['price'] * 0.6),
                'floor_area_size' => $groundArea,
                'floor_bedrooms' => max(1, (int) ceil($data['bedrooms'] / 2)),
                'floor_bathrooms' => max(1, (int) ceil($data['bathrooms'] / 2)),
                'floor_image' => $data['gallery'][0] ?? $data['featured_image'],
            ],
        ];

        if ($data['area_size'] >= 1600) {
            $upperArea = max(1, (int) $data['area_size'] - $groundArea);

            $floors[] = [
                'floor_title' => 'First Floor',
                'floor_description' => '<p>Private bedrooms, family lounge, and balcony access.</p>',
                'floor_price' => (int) $data['price'] - (int) round($data['price'] * 0.6),
                'floor_area_size' => $upperArea,
                'floor_bedrooms' => max(1, (int) floor($data['bedrooms'] / 2)),
                'floor_bathrooms' => max(1, (int) floor($data['bathrooms'] / 2)),
                'floor_image' => $data['gallery'][1] ?? $data['featured_image'],
            ];
        }

        foreach ($floors as $floor) {
            $this->insertIfMissing(
                'property_floor_plans',
                [
                    'property_id' => $propertyId,
                    'floor_title' => $floor['floor_title'],
                ],
                [
                    'floor_description' => $floor['floor_description'],
                    'floor_price' => $floor['floor_price'],
                    'floor_price_postfix' => 'Total',
                    'floor_area_size' => $floor['floor_area_size'],
                    'floor_area_size_postfix' => 'Sq. Ft.',
                    'floor_bedrooms' => $floor['floor_bedrooms'],
                    'floor_bathrooms' => $floor['floor_bathrooms'],
                    'floor_image' => $floor['floor_image'],
                ]
            );
        }
    }

    /**
     * Replace legacy template image filenames on existing demo rows.
     *
     * Fresh databases insert the new names directly; this keeps previously
     * seeded databases (including Docker volumes) pointing at existing files.
     */
    protected function upgradeLegacyImages(): void
    {
        $propertyMap = [
            '0e71e9f80e057ef6.jpg' => 'incognito-property-baneshwor-apartment.jpg',
            '0f087d18b80b3a49.jpg' => 'incognito-property-pokhara-bungalow.jpg',
        ];

        foreach ($propertyMap as $legacy => $current) {
            DB::table('properties')
                ->where('featured_image', $legacy)
                ->update(['featured_image' => $current]);
        }

        $galleryMap = [
            '0e71e9f80e057ef6.jpg' => '8d5ceab4fc531bcf.jpg',
            '0f087d18b80b3a49.jpg' => '504202676ded3f95.jpg',
            'IMG_4137_1567234297.JPG' => '975621e778cd446b.jpg',
            'IMG_4139_1567236859.JPG' => 'Crop525x350_1567318076.jpeg',
            'IMG_4143_1567237657.JPG' => '390b9e3475612829.jpg',
        ];

        foreach ($galleryMap as $legacy => $current) {
            DB::table('property_galleries')
                ->where('image', $legacy)
                ->update(['image' => $current]);

            DB::table('property_floor_plans')
                ->where('floor_image', $legacy)
                ->update(['floor_image' => $current]);
        }

        $documentMap = [
            'IMG_4137_1567234297.JPG' => 'incognito-document-lal-purja.jpg',
            'IMG_4139_1567236859.JPG' => 'incognito-document-ghar-naksa.jpg',
            'IMG_4143_1567237657.JPG' => 'incognito-document-tax-receipt.jpg',
        ];

        $documentColumns = ['lal_purja', 'ghar_naksa', 'trace_naksa', 'blueprint', 'charkilla', 'tax_receipt'];

        foreach ($documentMap as $legacy => $current) {
            foreach ($documentColumns as $column) {
                DB::table('property_documents')
                    ->where($column, $legacy)
                    ->update([$column => $current]);
            }
        }
    }

    protected function insertDocumentRow(int $propertyId, array $data, int $index): void
    {
        $documentImages = [
            'incognito-document-lal-purja.jpg',
            'incognito-document-ghar-naksa.jpg',
            'incognito-document-tax-receipt.jpg',
        ];

        $primary = $documentImages[$index % count($documentImages)];
        $secondary = $documentImages[($index + 1) % count($documentImages)];

        $this->insertIfMissing(
            'property_documents',
            ['property_id' => $propertyId],
            [
                'lal_purja' => $primary,
                'ghar_naksa' => $secondary,
                'trace_naksa' => null,
                'blueprint' => $primary,
                'charkilla' => null,
                'tax_receipt' => $secondary,
            ]
        );
    }
}
