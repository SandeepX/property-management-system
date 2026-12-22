<?php

use App\Models\User;
use Database\Seeders\AdminLoginSeeder;
use Database\Seeders\BloggerLoginSeeder;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\ManagerLoginSeeder;
use Database\Seeders\UserLoginSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

test('role login seeders create every demo account idempotently', function () {
    $this->seed(AdminLoginSeeder::class);
    $this->seed(ManagerLoginSeeder::class);
    $this->seed(UserLoginSeeder::class);
    $this->seed(BloggerLoginSeeder::class);

    $expected = [
        'admin@incognito.test' => 'Super Admin',
        'manager@incognito.test' => 'Manager',
        'manager2@incognito.test' => 'Manager',
        'user@incognito.test' => 'User',
        'user2@incognito.test' => 'User',
        'blogger@incognito.test' => 'Blogger',
    ];

    expect(User::count())->toBe(6);

    foreach ($expected as $email => $role) {
        $user = User::where('email', $email)->firstOrFail();

        expect((bool) $user->status)->toBeTrue()
            ->and($user->email_verified_at)->not->toBeNull()
            ->and($user->hasRole($role))->toBeTrue()
            ->and(Hash::check(DemoUserSeeder::DEMO_PASSWORD, $user->password))->toBeTrue();
    }

    $this->seed(AdminLoginSeeder::class);
    $this->seed(ManagerLoginSeeder::class);
    $this->seed(UserLoginSeeder::class);
    $this->seed(BloggerLoginSeeder::class);
    $this->seed(DemoUserSeeder::class);

    expect(User::count())->toBe(6)
        ->and(DB::table('model_has_roles')->count())->toBe(6);
});

test('role login seeders preserve existing account passwords when rerun', function () {
    $this->seed(AdminLoginSeeder::class);
    $admin = User::where('email', 'admin@incognito.test')->firstOrFail();
    $admin->forceFill(['password' => Hash::make('changed-password')])->save();

    $this->seed(AdminLoginSeeder::class);
    $this->seed(DemoUserSeeder::class);

    expect(User::where('email', 'admin@incognito.test')->count())->toBe(1)
        ->and(Hash::check('changed-password', $admin->fresh()->password))->toBeTrue();
});

test('a seeded admin can sign in through the admin login', function () {
    $this->seed(AdminLoginSeeder::class);

    $this->post('/admin/login', [
        'email' => 'admin@incognito.test',
        'password' => DemoUserSeeder::DEMO_PASSWORD,
    ])->assertRedirect('/admin');

    $this->assertAuthenticatedAs(User::where('email', 'admin@incognito.test')->firstOrFail());
});

test('seeded manager and owner accounts can sign in through web login', function () {
    $this->seed(ManagerLoginSeeder::class);
    $manager = User::where('email', 'manager@incognito.test')->firstOrFail();

    $this->post(route('fe.login'), [
        'email' => $manager->email,
        'password' => DemoUserSeeder::DEMO_PASSWORD,
    ])->assertRedirect(route('fe.home'));
    $this->assertAuthenticatedAs($manager);

    $this->post(route('fe.logout'));
    $this->assertGuest();

    $this->seed(UserLoginSeeder::class);
    $owner = User::where('email', 'user@incognito.test')->firstOrFail();

    $this->post(route('fe.login'), [
        'email' => $owner->email,
        'password' => DemoUserSeeder::DEMO_PASSWORD,
    ])->assertRedirect(route('fe.home'));
    $this->assertAuthenticatedAs($owner);
});
