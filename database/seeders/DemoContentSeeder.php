<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsDemoData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoContentSeeder extends Seeder
{
    use SeedsDemoData;

    /**
     * Seed demo site content and enrich baseline settings / about-us rows.
     */
    public function run(): void
    {
        $this->seedFaqs();
        $this->seedTestimonials();
        $this->seedSponsers();
        $this->seedPricingPlans();
        $this->seedPoliciesAndTerms();
        $this->seedNewsLetters();
        $this->enrichSiteSettings();
        $this->enrichAboutUs();
    }

    protected function seedFaqs(): void
    {
        $faqs = [
            [
                'How do I list my property on Incognito?',
                '<p>Create an account, sign in, and choose <strong>Post Property</strong>. Fill in the property details, upload photos and documents, and submit the listing for verification.</p>',
            ],
            [
                'What documents are required to sell a property?',
                '<p>Commonly required documents include the Lal Purja, Ghar Naksa, Trace Naksa, blueprint, tax receipt, and charkilla where applicable.</p>',
            ],
            [
                'How does property verification work?',
                '<p>Our team reviews the submitted property details and documents. Once verified, the listing becomes visible to the public and can be featured by an administrator.</p>',
            ],
            [
                'Are there any fees for requesting a property?',
                '<p>Browsing properties and sending an inquiry request is free for visitors. Optional promotional plans are available for property owners.</p>',
            ],
            [
                'How can I contact a property owner?',
                '<p>Open the property detail page and use the request form to share your contact details. The owner or assigned manager will get back to you.</p>',
            ],
        ];

        foreach ($faqs as [$question, $answer]) {
            $this->firstOrCreateId(
                'faqs',
                ['question' => $question],
                [
                    'answer' => $answer,
                    'status' => 1,
                    'video_id' => null,
                ]
            );
        }
    }

    protected function seedTestimonials(): void
    {
        $testimonials = [
            [
                'client_name' => 'Ramesh Adhikari',
                'client_company' => 'Himalayan Homes',
                'client_position' => 'Homeowner',
                'client_message' => 'Incognito made it easy to list my property and connect with serious buyers. The verification process gave everyone confidence.',
                'client_image' => 'ai-user-ramesh.jpg',
                'legacy_client_image' => 'user_1564739374.jpg',
            ],
            [
                'client_name' => 'Maya Thapa',
                'client_company' => 'Pokhara Stays',
                'client_position' => 'Property Investor',
                'client_message' => 'I found a reliable manager for my rental property through the platform. The whole experience was transparent and straightforward.',
                'client_image' => 'ai-user-maya.jpg',
                'legacy_client_image' => 'team-4_1567063616.jpg',
            ],
            [
                'client_name' => 'Aarav Sharma',
                'client_company' => 'Incognito Realty',
                'client_position' => 'Property Manager',
                'client_message' => 'Managing client properties is much simpler with clear listings and a smooth owner-manager workflow.',
                'client_image' => 'ai-user-aarav.jpg',
                'legacy_client_image' => 'team-2_1564739316.jpg',
            ],
            [
                'client_name' => 'Nisha Karki',
                'client_company' => 'Valley Living Magazine',
                'client_position' => 'Editor',
                'client_message' => 'The blog and market insights are a great resource for anyone exploring real estate in Nepal.',
                'client_image' => 'ai-user-nisha.jpg',
                'legacy_client_image' => 'user_1567418013.jpg',
            ],
        ];

        foreach ($testimonials as $testimonial) {
            $legacyImage = $testimonial['legacy_client_image'] ?? null;

            $testimonialId = $this->firstOrCreateId(
                'testimonials',
                [
                    'client_name' => $testimonial['client_name'],
                    'client_company' => $testimonial['client_company'],
                ],
                [
                    'client_position' => $testimonial['client_position'],
                    'client_message' => $testimonial['client_message'],
                    'client_image' => $testimonial['client_image'],
                    'status' => 1,
                ]
            );

            if ($legacyImage !== null) {
                DB::table('testimonials')
                    ->where('id', $testimonialId)
                    ->where('client_image', $legacyImage)
                    ->update(['client_image' => $testimonial['client_image']]);
            }
        }
    }

    protected function seedSponsers(): void
    {
        $sponsers = [
            [
                'company_name' => 'Himalayan Bank',
                'company_website' => 'https://www.himalayanbank.com',
                'company_logo' => 'realestate-logo-05_1566891165_1566911495.png',
            ],
            [
                'company_name' => 'Nepal Telecom',
                'company_website' => 'https://www.ntc.net.np',
                'company_logo' => 'partner-nepal-telecom.png',
                'legacy_logo' => 'web-logo-01-01-01_1566974389.png',
            ],
            [
                'company_name' => 'Chaudhary Group',
                'company_website' => 'https://www.cgcorp.com',
                'company_logo' => 'partner-chaudhary-group.png',
                'legacy_logo' => 'website-logo_1568012743.png',
            ],
        ];

        foreach ($sponsers as $sponser) {
            $sponserId = $this->firstOrCreateId(
                'sponsers',
                ['company_name' => $sponser['company_name']],
                [
                    'company_website' => $sponser['company_website'],
                    'company_logo' => $sponser['company_logo'],
                    'status' => 1,
                ]
            );

            if (! empty($sponser['legacy_logo'])) {
                DB::table('sponsers')
                    ->where('id', $sponserId)
                    ->where('company_logo', $sponser['legacy_logo'])
                    ->update(['company_logo' => $sponser['company_logo']]);
            }
        }
    }

    protected function seedPricingPlans(): void
    {
        $plans = [
            [
                'plan_name' => 'Basic',
                'slug' => 'basic',
                'price' => '0',
                'price_postfix' => '/year',
                'features' => [
                    'Up to 3 property listings',
                    'Basic search visibility',
                    'Email support',
                ],
                'isFeatured' => 0,
            ],
            [
                'plan_name' => 'Advance',
                'slug' => 'advance',
                'price' => '2500',
                'price_postfix' => '/year',
                'features' => [
                    'Up to 15 property listings',
                    'Featured listing credits',
                    'Priority search visibility',
                    'Verified owner badge',
                    'Email and phone support',
                ],
                'isFeatured' => 1,
            ],
            [
                'plan_name' => 'Premium',
                'slug' => 'premium',
                'price' => '5000',
                'price_postfix' => '/year',
                'features' => [
                    'Unlimited property listings',
                    'Featured listing credits',
                    'Top search placement',
                    'Dedicated account manager',
                    'Analytics dashboard',
                    'Priority support',
                    'Custom property marketing',
                ],
                'isFeatured' => 0,
            ],
        ];

        foreach ($plans as $plan) {
            $this->firstOrCreateId(
                'pricing_plans',
                ['slug' => $plan['slug']],
                [
                    'plan_name' => $plan['plan_name'],
                    'price' => $plan['price'],
                    'price_postfix' => $plan['price_postfix'],
                    'features' => json_encode($plan['features'], JSON_UNESCAPED_UNICODE),
                    'isFeatured' => $plan['isFeatured'],
                    'status' => 1,
                ]
            );
        }
    }

    protected function seedPoliciesAndTerms(): void
    {
        $policies = [
            'Information We Collect' => '<p>We collect the information you provide when creating an account, listing a property, submitting an inquiry, or contacting us. This may include your name, email, phone number, address, and property details.</p>',
            'How We Use Your Information' => '<p>We use your information to operate the platform, verify listings, connect owners with interested visitors, send service notifications, and improve our services.</p>',
            'Cookies and Data Security' => '<p>We use cookies to keep you signed in and remember your preferences. We apply reasonable technical and organisational measures to protect your personal information.</p>',
        ];

        foreach ($policies as $topic => $description) {
            $this->firstOrCreateId(
                'privacy_policies',
                ['topic' => $topic],
                [
                    'description' => $description,
                    'status' => 1,
                ]
            );
        }

        $terms = [
            'Use of the Platform' => '<p>By using Incognito, you agree to provide accurate information and to use the platform only for lawful property-related purposes.</p>',
            'Property Listings and Verification' => '<p>Listings are subject to review and verification. Verification does not constitute a guarantee of title or condition, and users should perform their own due diligence.</p>',
            'Payments and Subscriptions' => '<p>Optional paid plans are billed according to the plan details shown on the pricing page. Fees for paid plans are non-refundable unless required by applicable law.</p>',
        ];

        foreach ($terms as $topic => $description) {
            $this->firstOrCreateId(
                'term_conditions',
                ['topic' => $topic],
                [
                    'description' => $description,
                    'status' => 1,
                ]
            );
        }
    }

    protected function seedNewsLetters(): void
    {
        $newsLetters = [
            [
                'title' => 'December 2026 Real Estate Market Update',
                'body' => '<p>Stay up to date with the latest property trends across Kathmandu, Pokhara, and other major cities in Nepal.</p>',
                'image' => 'blog-2_1568181439.jpg',
                'isPublished' => 1,
            ],
            [
                'title' => 'Tips for First-Time Home Buyers',
                'body' => '<p>Planning your budget, checking documents, and choosing the right neighbourhood are key steps for first-time buyers.</p>',
                'image' => 'blog-1_1567064024.jpg',
                'isPublished' => 1,
            ],
            [
                'title' => 'Year-End Investment Webinar Invitation',
                'body' => '<p>Join our upcoming webinar on real estate investment planning for the coming year.</p>',
                'image' => 'city-offer1_1567319584.jpg',
                'isPublished' => 0,
            ],
        ];

        foreach ($newsLetters as $newsLetter) {
            $this->firstOrCreateId(
                'news_letters',
                ['title' => $newsLetter['title']],
                [
                    'body' => $newsLetter['body'],
                    'image' => $newsLetter['image'],
                    'isPublished' => $newsLetter['isPublished'],
                ]
            );
        }
    }

    protected function enrichSiteSettings(): void
    {
        $settingId = DB::table('site_settings')->value('id');

        if ($settingId === null) {
            $settingId = DB::table('site_settings')->insertGetId($this->withTimestamps([
                'site_title' => 'Real Estate',
                'site_subtitle' => 'real estate',
            ]));
        }

        $this->fillMissingFields(
            'site_settings',
            (int) $settingId,
            [
                'site_title' => 'Incognito Real Estate',
                'site_subtitle' => 'Find Your Dream Property',
                'site_logo' => 'incognito-logo.png',
                'site_favicon' => 'incognito-favicon.png',
                'email' => 'info@incognito.com',
                'alt_email' => 'support@incognito.com',
                'phone' => '+977-1-4123456',
                'mobile' => '+977-9800000000',
                'address' => 'Durbar Marg, Kathmandu, Nepal',
                'facebook' => 'https://www.facebook.com/incognito',
                'twitter' => 'https://twitter.com/incognito',
                'linkedin' => 'https://www.linkedin.com/company/incognito',
                'instagram' => 'https://www.instagram.com/incognito',
                'description' => '<p>Incognito is a modern property management and real estate platform connecting buyers, sellers, owners, and managers across Nepal.</p>',
                'map_location' => '<p>Durbar Marg, Kathmandu, Nepal — <a href="https://www.openstreetmap.org/?mlat=27.7172&amp;mlon=85.3240#map=13/27.7172/85.3240" target="_blank" rel="noopener">View on OpenStreetMap</a></p>',
                'meta_title' => 'Incognito Real Estate',
                'meta_keywords' => 'real estate, property management, Nepal, apartments, houses, land',
                'meta_description' => 'Browse verified properties, connect with owners and managers, and manage listings with Incognito.',
                'copyright_text' => 'All Rights Reserved © Mr Incognito',
            ],
            [
                'site_title' => 'Real Estate',
                'site_subtitle' => 'real estate',
            ]
        );

        // Replace legacy template logo filenames in existing databases so
        // browsers and Docker volumes pick up the fresh Incognito artwork.
        DB::table('site_settings')
            ->where('id', $settingId)
            ->whereIn('site_logo', ['website-logo_1568012743.png', 'web-logo-01-01-01_1566974389.png'])
            ->update(['site_logo' => 'incognito-logo.png', 'updated_at' => now()]);

        DB::table('site_settings')
            ->where('id', $settingId)
            ->whereIn('site_favicon', ['web-logo-01-01-01_1566974389.png', 'website-logo_1568012743.png'])
            ->update(['site_favicon' => 'incognito-favicon.png', 'updated_at' => now()]);
    }

    protected function enrichAboutUs(): void
    {
        $aboutId = DB::table('about_us')->value('id');

        if ($aboutId === null) {
            $aboutId = DB::table('about_us')->insertGetId($this->withTimestamps([
                'title' => 'About Us',
                'ceo_message' => 'real estate',
            ]));
        }

        $this->fillMissingFields(
            'about_us',
            (int) $aboutId,
            [
                'title' => 'About Incognito',
                'bg_image' => 'md-property-2_1567069294.jpg',
                'ceo_message' => '<p>Welcome to Incognito. Our mission is to make property buying, selling, renting, and management simpler and more transparent for everyone in Nepal.</p>',
                'ceo_image' => 'ai-team-sunita.jpg',
                'overview' => '<p>Incognito brings together property owners, managers, buyers, and tenants on one trusted platform. From verified listings to practical market insights, we help people make confident property decisions.</p>',
                'our_mission' => '<p>To simplify real estate transactions by connecting people with verified properties and reliable professionals.</p>',
                'our_vision' => '<p>To become Nepal\'s most trusted property management and real estate discovery platform.</p>',
                'our_statements' => '<p>We believe in transparency, responsible listings, and helping every client find the right property with confidence.</p>',
            ],
            [
                'title' => 'About Us',
                'ceo_message' => 'real estate',
            ]
        );

        DB::table('about_us')
            ->where('id', $aboutId)
            ->where('ceo_image', 'user_1562587229.jpg')
            ->update(['ceo_image' => 'ai-team-sunita.jpg']);
    }
}
