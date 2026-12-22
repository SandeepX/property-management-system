<?php

namespace Database\Seeders;

use App\Enums\ManagerRequestType;
use Database\Seeders\Concerns\SeedsDemoData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoEngagementSeeder extends Seeder
{
    use SeedsDemoData;

    /**
     * Seed demo contact messages, subscribers, favourites, property requests,
     * and manager requests.
     */
    public function run(): void
    {
        $this->seedContactMessages();
        $this->seedSubscribers();
        $this->seedFavourites();
        $this->seedManagerRequests();
        $this->seedPropertyRequests();
    }

    protected function seedContactMessages(): void
    {
        $messages = [
            [
                'name' => 'Bikash Shrestha',
                'email' => 'bikash.shrestha@example.test',
                'subject' => 'Inquiry about Lakeside Modern Villa',
                'phone' => '9801234567',
                'message' => 'Hello, I would like to schedule a viewing for the Lakeside Modern Villa this weekend.',
            ],
            [
                'name' => 'Anita Rai',
                'email' => 'anita.rai@example.test',
                'subject' => 'Question about property verification',
                'phone' => '9812345678',
                'message' => 'How long does the verification process take after submitting documents?',
            ],
            [
                'name' => 'Sujan Lama',
                'email' => 'sujan.lama@example.test',
                'subject' => 'Office space availability',
                'phone' => '9823456789',
                'message' => 'Is the Thamel Commercial Complex still available for rent from next month?',
            ],
            [
                'name' => 'Pooja Koirala',
                'email' => 'pooja.koirala@example.test',
                'subject' => 'Listing my property',
                'phone' => '9834567890',
                'message' => 'I would like to list my apartment in Lalitpur. Could you guide me through the process?',
            ],
        ];

        foreach ($messages as $message) {
            $this->firstOrCreateId(
                'contact_messages',
                [
                    'email' => $message['email'],
                    'subject' => $message['subject'],
                ],
                [
                    'name' => $message['name'],
                    'phone' => $message['phone'],
                    'message' => $message['message'],
                ]
            );
        }
    }

    protected function seedSubscribers(): void
    {
        $subscribers = [
            ['email' => 'subscriber1@incognito.test', 'status' => 1, 'token' => null],
            ['email' => 'subscriber2@incognito.test', 'status' => 1, 'token' => null],
            ['email' => 'subscriber3@incognito.test', 'status' => 1, 'token' => null],
            ['email' => 'pending.subscriber@incognito.test', 'status' => 0, 'token' => 'demo-subscription-token'],
        ];

        foreach ($subscribers as $subscriber) {
            $this->firstOrCreateId(
                'subscribers',
                ['email' => $subscriber['email']],
                [
                    'status' => $subscriber['status'],
                    'token' => $subscriber['token'],
                ]
            );
        }
    }

    protected function seedFavourites(): void
    {
        $userIds = DB::table('users')->pluck('id', 'email');
        $propertyIds = DB::table('properties')->pluck('id', 'slug');

        $favourites = [
            ['user' => 'user@incognito.test', 'property' => 'baneshwor-family-apartment'],
            ['user' => 'user@incognito.test', 'property' => 'thamel-commercial-complex'],
            ['user' => 'user@incognito.test', 'property' => 'baluwatar-luxury-apartment'],
            ['user' => 'user2@incognito.test', 'property' => 'lakeside-modern-villa'],
            ['user' => 'user2@incognito.test', 'property' => 'pokhara-view-bungalow'],
            ['user' => 'user2@incognito.test', 'property' => 'bhaktapur-residential-plot'],
        ];

        $rows = [];

        foreach ($favourites as $favourite) {
            if (! isset($userIds[$favourite['user']], $propertyIds[$favourite['property']])) {
                continue;
            }

            $rows[] = [
                'user_id' => $userIds[$favourite['user']],
                'property_id' => $propertyIds[$favourite['property']],
            ];
        }

        $this->insertOrIgnoreWithTimestamps('user_fav_properties', $rows);
    }

    protected function seedManagerRequests(): void
    {
        $userIds = DB::table('users')->pluck('id', 'email');
        $propertyIds = DB::table('properties')->pluck('id', 'slug');

        $requests = [
            [
                'property' => 'lakeside-modern-villa',
                'user' => 'user@incognito.test',
                'manager' => 'manager@incognito.test',
                'request_type' => ManagerRequestType::CreateManager->value,
                'isCompleted' => 1,
            ],
            [
                'property' => 'baneshwor-family-apartment',
                'user' => 'user2@incognito.test',
                'manager' => 'manager2@incognito.test',
                'request_type' => ManagerRequestType::CreateManager->value,
                'isCompleted' => 1,
            ],
            [
                'property' => 'lalitpur-garden-house',
                'user' => 'user@incognito.test',
                'manager' => 'manager2@incognito.test',
                'request_type' => ManagerRequestType::CreateManager->value,
                'isCompleted' => 0,
            ],
            [
                'property' => 'butwal-corner-shop',
                'user' => 'user2@incognito.test',
                'manager' => 'manager2@incognito.test',
                'request_type' => ManagerRequestType::UpdateManager->value,
                'isCompleted' => 1,
            ],
        ];

        foreach ($requests as $request) {
            $this->insertIfMissing(
                'manager_requests',
                [
                    'property_id' => $propertyIds[$request['property']],
                    'user_id' => $userIds[$request['user']],
                    'request_type' => $request['request_type'],
                ],
                [
                    'manager_id' => $userIds[$request['manager']],
                    'isCompleted' => $request['isCompleted'],
                ]
            );
        }
    }

    protected function seedPropertyRequests(): void
    {
        $propertyIds = DB::table('properties')->pluck('id', 'slug');

        $requests = [
            [
                'property' => 'lakeside-modern-villa',
                'name' => 'Gita Poudel',
                'email' => 'gita.poudel@example.test',
                'phone' => '9841000001',
                'address' => 'Lakeside, Pokhara',
                'message' => 'I am interested in the Lakeside Modern Villa. Please contact me with more details.',
            ],
            [
                'property' => 'baneshwor-family-apartment',
                'name' => 'Hari Bahadur',
                'email' => 'hari.bahadur@example.test',
                'phone' => '9841000002',
                'address' => 'New Baneshwor, Kathmandu',
                'message' => 'I would like to know about the parking and maintenance charges for this apartment.',
            ],
            [
                'property' => 'pokhara-view-bungalow',
                'name' => 'Sabina Tamang',
                'email' => 'sabina.tamang@example.test',
                'phone' => '9841000003',
                'address' => 'Bagar, Pokhara',
                'message' => 'Is the price negotiable? I can visit this weekend.',
            ],
            [
                'property' => 'thamel-commercial-complex',
                'name' => 'Kiran Shakya',
                'email' => 'kiran.shakya@example.test',
                'phone' => '9841000004',
                'address' => 'Thamel, Kathmandu',
                'message' => 'We are looking for an office for our travel agency. Can we schedule a visit?',
            ],
            [
                'property' => 'lalitpur-garden-house',
                'name' => 'Nabin Rai',
                'email' => 'nabin.rai@example.test',
                'phone' => '9841000005',
                'address' => 'Jhamsikhel, Lalitpur',
                'message' => 'Please share the exact location and documentation details for this house.',
            ],
        ];

        foreach ($requests as $request) {
            $this->insertIfMissing(
                'property_requests',
                [
                    'property_id' => $propertyIds[$request['property']],
                    'email' => $request['email'],
                    'message' => $request['message'],
                ],
                [
                    'name' => $request['name'],
                    'phone' => $request['phone'],
                    'address' => $request['address'],
                ]
            );
        }
    }
}
