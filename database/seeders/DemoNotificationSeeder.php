<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\Concerns\SeedsDemoData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DemoNotificationSeeder extends Seeder
{
    use SeedsDemoData;

    /**
     * Seed demo database notifications for administrators, owners, and managers.
     *
     * Rows use deterministic UUIDs so repeated seeding never duplicates them.
     */
    public function run(): void
    {
        $users = DB::table('users')->get()->keyBy('email');

        if ($users->isEmpty()) {
            return;
        }

        $admin = $users->get('admin@incognito.test');
        $owner = $users->get('user@incognito.test');
        $ownerTwo = $users->get('user2@incognito.test');
        $manager = $users->get('manager@incognito.test');
        $managerTwo = $users->get('manager2@incognito.test');

        if (! $admin || ! $owner || ! $ownerTwo) {
            return;
        }

        $rows = [];
        $now = now();

        $add = function (
            string $id,
            string $type,
            object $notifiable,
            array $data,
            ?string $createdAt = null,
            ?string $readAt = null
        ) use (&$rows, $now) {
            $created = $createdAt ? Carbon::parse($createdAt) : $now->copy();
            $read = $readAt ? Carbon::parse($readAt) : null;

            $rows[] = [
                'id' => $id,
                'type' => $type,
                'notifiable_type' => User::class,
                'notifiable_id' => $notifiable->id,
                'data' => json_encode($data),
                'read_at' => $read,
                'created_at' => $created,
                'updated_at' => $created,
            ];
        };

        $userPayload = fn (object $user) => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'user_image' => $user->user_image,
        ];

        /* -----------------------------------------------------------------
         | Admin notifications
         | ---------------------------------------------------------------*/

        $pendingProperty = DB::table('properties')->where('slug', 'chabahil-duplex-house')->first();
        $featuredProperty = DB::table('properties')->where('slug', 'butwal-corner-shop')->first();
        $contactMessage = DB::table('contact_messages')->where('email', 'bikash.shrestha@example.test')->first();
        $managerRequest = DB::table('manager_requests')->orderBy('id')->first();

        $add(
            '10000000-0000-4000-8000-000000000001',
            'App\Notifications\PropertyVerificationRequestNotification',
            $admin,
            [
                'message' => 'Verification request for the property "'.($pendingProperty->title ?? 'Chabahil Duplex House').'".',
                'action' => route('admin.request.verification', [], false),
                'property' => [
                    'id' => $pendingProperty->id ?? null,
                    'title' => $pendingProperty->title ?? 'Chabahil Duplex House',
                    'slug' => $pendingProperty->slug ?? 'chabahil-duplex-house',
                ],
                'user' => $userPayload($owner),
            ],
            $now->copy()->subMinutes(20)->toDateTimeString()
        );

        $add(
            '10000000-0000-4000-8000-000000000002',
            'App\Notifications\ManagerRequestNotification',
            $admin,
            [
                'message' => 'Aarav Sharma has requested a manager change for Lalitpur Garden House.',
                'action' => $managerRequest
                    ? route('admin.request.single', $managerRequest->id, false)
                    : route('admin.request.index', [], false),
                'user' => $userPayload($manager ?? $owner),
            ],
            $now->copy()->subMinutes(45)->toDateTimeString()
        );

        $add(
            '10000000-0000-4000-8000-000000000003',
            'App\Notifications\ContactMessageNotificaiton',
            $admin,
            [
                'message' => 'New enquiry message from '.($contactMessage->name ?? 'Bikash Shrestha').' about Lakeside Modern Villa.',
                'action' => $contactMessage
                    ? route('admin.messages.single', $contactMessage->id, false)
                    : route('admin.messages', [], false),
            ],
            $now->copy()->subHours(2)->toDateTimeString()
        );

        $add(
            '10000000-0000-4000-8000-000000000004',
            'App\Notifications\PropertyVerificationRequestNotification',
            $admin,
            [
                'message' => 'Feature request for the property "'.($featuredProperty->title ?? 'Butwal Corner Shop').'".',
                'action' => route('admin.request.featured', [], false),
                'property' => [
                    'id' => $featuredProperty->id ?? null,
                    'title' => $featuredProperty->title ?? 'Butwal Corner Shop',
                    'slug' => $featuredProperty->slug ?? 'butwal-corner-shop',
                ],
                'user' => $userPayload($ownerTwo),
            ],
            $now->copy()->subDay()->toDateTimeString(),
            $now->copy()->subHours(20)->toDateTimeString()
        );

        $add(
            '10000000-0000-4000-8000-000000000005',
            'App\Notifications\RequestToBeManager',
            $admin,
            [
                'message' => ' has requested to be a manager.',
                'action' => route('admin.manager.request', [], false),
                'user' => $userPayload($ownerTwo),
            ],
            $now->copy()->subDays(2)->toDateTimeString(),
            $now->copy()->subDay()->toDateTimeString()
        );

        $add(
            '10000000-0000-4000-8000-000000000006',
            'App\Notifications\ContactMessageNotificaiton',
            $admin,
            [
                'message' => 'New enquiry message from Pooja Koirala about listing an apartment in Lalitpur.',
                'action' => route('admin.messages', [], false),
            ],
            $now->copy()->subDays(3)->toDateTimeString(),
            $now->copy()->subDays(2)->toDateTimeString()
        );

        /* -----------------------------------------------------------------
         | Owner notifications
         | ---------------------------------------------------------------*/

        $add(
            '20000000-0000-4000-8000-000000000001',
            'App\Notifications\UserNotification',
            $owner,
            [
                'message' => 'Your property "Lakeside Modern Villa" has been verified and is now live.',
                'action' => route('user.property.index', [], false),
                'image' => '011ff43ba5669b3b.jpg',
                'user' => $userPayload($owner),
                'androidMessage' => null,
            ],
            $now->copy()->subMinutes(35)->toDateTimeString()
        );

        $add(
            '20000000-0000-4000-8000-000000000002',
            'App\Notifications\UserNotification',
            $owner,
            [
                'message' => 'New enquiry received for "Pokhara View Bungalow".',
                'action' => route('fe.user.property.requests', 'pokhara-view-bungalow', false),
                'image' => 'incognito-property-pokhara-bungalow.jpg',
                'user' => $userPayload($owner),
                'androidMessage' => null,
            ],
            $now->copy()->subHours(3)->toDateTimeString()
        );

        $add(
            '20000000-0000-4000-8000-000000000003',
            'App\Notifications\UserNotification',
            $owner,
            [
                'message' => 'Your featured request for "Baluwatar Luxury Apartment" has been approved.',
                'action' => route('user.property.index', [], false),
                'image' => '504202676ded3f95.jpg',
                'user' => $userPayload($owner),
                'androidMessage' => null,
            ],
            $now->copy()->subDay()->toDateTimeString()
        );

        $add(
            '20000000-0000-4000-8000-000000000004',
            'App\Notifications\UserNotification',
            $owner,
            [
                'message' => 'Manager assignment for "Lakeside Modern Villa" is active.',
                'action' => route('user.property.manager.index', [], false),
                'image' => '011ff43ba5669b3b.jpg',
                'user' => $userPayload($owner),
                'androidMessage' => null,
            ],
            $now->copy()->subDays(2)->toDateTimeString(),
            $now->copy()->subDay()->toDateTimeString()
        );

        $add(
            '20000000-0000-4000-8000-000000000005',
            'App\Notifications\UserNotification',
            $owner,
            [
                'message' => 'New enquiry received for "Lalitpur Garden House".',
                'action' => route('fe.user.property.requests', 'lalitpur-garden-house', false),
                'image' => '25b403683c87c5a4.jpg',
                'user' => $userPayload($owner),
                'androidMessage' => null,
            ],
            $now->copy()->subDays(3)->toDateTimeString(),
            $now->copy()->subDays(2)->toDateTimeString()
        );

        $add(
            '20000000-0000-4000-8000-000000000006',
            'App\Notifications\UserNotification',
            $owner,
            [
                'message' => 'Welcome to Incognito. Complete your profile to start listing properties.',
                'action' => route('user.profile', [], false),
                'image' => $owner->user_image,
                'user' => $userPayload($owner),
                'androidMessage' => null,
            ],
            $now->copy()->subDays(5)->toDateTimeString(),
            $now->copy()->subDays(4)->toDateTimeString()
        );

        /* -----------------------------------------------------------------
         | Second owner notifications
         | ---------------------------------------------------------------*/

        $add(
            '30000000-0000-4000-8000-000000000001',
            'App\Notifications\UserNotification',
            $ownerTwo,
            [
                'message' => 'Your property "Baneshwor Family Apartment" is verified and featured.',
                'action' => route('user.property.index', [], false),
                'image' => 'incognito-property-baneshwor-apartment.jpg',
                'user' => $userPayload($ownerTwo),
                'androidMessage' => null,
            ],
            $now->copy()->subMinutes(50)->toDateTimeString()
        );

        $add(
            '30000000-0000-4000-8000-000000000002',
            'App\Notifications\UserNotification',
            $ownerTwo,
            [
                'message' => 'New enquiry received for "Baneshwor Family Apartment".',
                'action' => route('fe.user.property.requests', 'baneshwor-family-apartment', false),
                'image' => 'incognito-property-baneshwor-apartment.jpg',
                'user' => $userPayload($ownerTwo),
                'androidMessage' => null,
            ],
            $now->copy()->subHours(5)->toDateTimeString()
        );

        $add(
            '30000000-0000-4000-8000-000000000003',
            'App\Notifications\UserNotification',
            $ownerTwo,
            [
                'message' => 'Your feature request for "Butwal Corner Shop" is under review.',
                'action' => route('user.property.index', [], false),
                'image' => '390b9e3475612829.jpg',
                'user' => $userPayload($ownerTwo),
                'androidMessage' => null,
            ],
            $now->copy()->subDays(2)->toDateTimeString(),
            $now->copy()->subDay()->toDateTimeString()
        );

        $add(
            '30000000-0000-4000-8000-000000000004',
            'App\Notifications\UserNotification',
            $ownerTwo,
            [
                'message' => 'Welcome to Incognito. Add your property details to reach more buyers.',
                'action' => route('user.property.create', [], false),
                'image' => $ownerTwo->user_image,
                'user' => $userPayload($ownerTwo),
                'androidMessage' => null,
            ],
            $now->copy()->subDays(4)->toDateTimeString(),
            $now->copy()->subDays(3)->toDateTimeString()
        );

        /* -----------------------------------------------------------------
         | Manager notifications
         | ---------------------------------------------------------------*/

        if ($manager) {
            $add(
                '40000000-0000-4000-8000-000000000001',
                'App\Notifications\UserNotification',
                $manager,
                [
                    'message' => 'You have been assigned as a manager for the property "Lakeside Modern Villa".',
                    'action' => route('manager.property.index', [], false),
                    'image' => '011ff43ba5669b3b.jpg',
                    'user' => $userPayload($manager),
                    'androidMessage' => null,
                ],
                $now->copy()->subHours(6)->toDateTimeString()
            );

            $add(
                '40000000-0000-4000-8000-000000000002',
                'App\Notifications\UserNotification',
                $manager,
                [
                    'message' => 'You have been assigned as a manager for the property "Thamel Commercial Complex".',
                    'action' => route('manager.property.index', [], false),
                    'image' => '136b8ca191571d43.jpg',
                    'user' => $userPayload($manager),
                    'androidMessage' => null,
                ],
                $now->copy()->subDays(2)->toDateTimeString(),
                $now->copy()->subDay()->toDateTimeString()
            );
        }

        if ($managerTwo) {
            $add(
                '50000000-0000-4000-8000-000000000001',
                'App\Notifications\UserNotification',
                $managerTwo,
                [
                    'message' => 'You have been assigned as a manager for the property "Baneshwor Family Apartment".',
                    'action' => route('manager.property.index', [], false),
                    'image' => 'incognito-property-baneshwor-apartment.jpg',
                    'user' => $userPayload($managerTwo),
                    'androidMessage' => null,
                ],
                $now->copy()->subHours(8)->toDateTimeString()
            );
        }

        if ($rows !== []) {
            DB::table('notifications')->insertOrIgnore($rows);
        }

        $this->upgradeLegacyNotificationImages();
    }

    /**
     * Replace legacy template image filenames stored in seeded notification payloads.
     */
    protected function upgradeLegacyNotificationImages(): void
    {
        $map = [
            '0e71e9f80e057ef6.jpg' => 'incognito-property-baneshwor-apartment.jpg',
            '0f087d18b80b3a49.jpg' => 'incognito-property-pokhara-bungalow.jpg',
        ];

        $notifications = DB::table('notifications')
            ->where(function ($query) use ($map) {
                foreach (array_keys($map) as $legacy) {
                    $query->orWhere('data', 'like', '%'.$legacy.'%');
                }
            })
            ->get(['id', 'data']);

        foreach ($notifications as $notification) {
            $data = json_decode((string) $notification->data, true);

            if (! is_array($data)) {
                continue;
            }

            if (isset($data['image']) && isset($map[$data['image']])) {
                $data['image'] = $map[$data['image']];

                DB::table('notifications')
                    ->where('id', $notification->id)
                    ->update(['data' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
            }
        }
    }
}
