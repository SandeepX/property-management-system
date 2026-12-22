<?php

use App\Models\ContactMessage;
use Database\Seeders\SiteSettingSeeder;

beforeEach(function () {
    $this->seedRoles();
    $this->seed(SiteSettingSeeder::class);
});

test('super admin can view reports page', function () {
    $superAdmin = $this->makeUser([], 'Super Admin');
    $this->makeUser([], 'Manager');

    $response = $this->actingAs($superAdmin)->get(route('admin.reports.index'));

    $response->assertOk();
    $response->assertSee('Reports');
    $response->assertSee('Verified Properties');
    $response->assertSee('Users by Role');
});

test('non super admin is forbidden from reports page', function () {
    $user = $this->makeUser([], 'User');
    $manager = $this->makeUser([], 'Manager');

    $this->actingAs($user)
        ->get(route('admin.reports.index'))
        ->assertForbidden();

    $this->actingAs($manager)
        ->get(route('admin.reports.index'))
        ->assertForbidden();
});

test('super admin dashboard shows real database overview and recent activity', function () {
    $superAdmin = $this->makeUser(['name' => 'Dashboard Admin'], 'Super Admin');
    $manager = $this->makeUser(['name' => 'Dashboard Manager'], 'Manager');
    $owner = $this->makeUser(['name' => 'Dashboard Owner'], 'User');

    $property = $this->makeProperty([
        'title' => 'Dashboard Demo Property',
        'verify_status' => 'pending',
        'feature_status' => 'pending',
    ], $owner);

    $this->makeManagerRequest($property, $owner, $manager, [
        'request_type' => 'create_manager',
        'isCompleted' => false,
    ]);

    $message = new ContactMessage;
    $message->name = 'Dashboard Visitor';
    $message->email = 'dashboard-visitor@example.test';
    $message->subject = 'Dashboard Enquiry';
    $message->phone = '9800000000';
    $message->message = 'Please share more details.';
    $message->save();

    $response = $this->actingAs($superAdmin)->get(route('admin.dashboard'));

    $response->assertOk();
    $response->assertSee('Welcome back, Dashboard Admin');
    $response->assertSee('Total Properties');
    $response->assertSee('Latest Properties');
    $response->assertSee('Dashboard Demo Property');
    $response->assertSee('Action Required');
    $response->assertSee('Latest Manager Requests');
    $response->assertSee('Dashboard Manager');
    $response->assertSee('Latest Contact Messages');
    $response->assertSee('Dashboard Enquiry');
    $response->assertSee('Latest Users');
    $response->assertSee('Dashboard Owner');
    $response->assertSee('Latest Property Enquiries');
});

test('non super admin is forbidden from the admin dashboard', function () {
    $user = $this->makeUser([], 'User');
    $manager = $this->makeUser([], 'Manager');

    $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($manager)->get(route('admin.dashboard'))->assertForbidden();
});
