<?php

use App\Notifications\PropertyVerificationRequestNotification;
use App\Services\PropertyVerificationService;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    $this->seedRoles();
    Notification::fake();
});

test('owner or manager can request verification and admin is notified', function () {
    $admin = $this->makeUser([], 'Super Admin');
    $owner = $this->makeUser([], 'User');
    $manager = $this->makeUser([], 'Manager');
    $stranger = $this->makeUser([], 'User');

    $property = $this->makeProperty(['verify_status' => 'verified'], $owner);

    $service = $this->app->make(PropertyVerificationService::class);

    $denied = $service->requestVerification($property, $stranger);
    $this->assertFalse($denied['ok']);
    $this->assertSame('verified', $property->fresh()->verify_status);

    $allowed = $service->requestVerification($property, $owner);
    $this->assertTrue($allowed['ok']);
    $this->assertSame('pending', $property->fresh()->verify_status);
    Notification::assertSentTo($admin, PropertyVerificationRequestNotification::class);

    $property->information->manager_id = $manager->id;
    $property->information->save();

    $property->verify_status = 'verified';
    $property->save();

    $managerResult = $service->requestVerification($property, $manager);
    $this->assertTrue($managerResult['ok']);
    $this->assertSame('pending', $property->fresh()->verify_status);
});

test('owner can request featuring', function () {
    $admin = $this->makeUser([], 'Super Admin');
    $owner = $this->makeUser([], 'User');
    $property = $this->makeProperty(['feature_status' => 'unfeatured'], $owner);

    $service = $this->app->make(PropertyVerificationService::class);
    $result = $service->requestFeaturing($property, $owner);

    $this->assertTrue($result['ok']);
    $this->assertSame('pending', $property->fresh()->feature_status);
    Notification::assertSentTo($admin, PropertyVerificationRequestNotification::class);
});

test('toggle verification switches status and sets timestamp', function () {
    $owner = $this->makeUser([], 'User');
    $property = $this->makeProperty(['verify_status' => 'verified'], $owner);

    $service = $this->app->make(PropertyVerificationService::class);
    $service->toggleVerification($property);

    $property->refresh();
    $this->assertSame('unverified', $property->verify_status);
    $this->assertNotNull($property->verified_at);

    $service->toggleVerification($property);
    $this->assertSame('verified', $property->fresh()->verify_status);
});

test('mark featured and toggle featured', function () {
    $owner = $this->makeUser([], 'User');
    $property = $this->makeProperty(['feature_status' => 'unfeatured'], $owner);

    $service = $this->app->make(PropertyVerificationService::class);
    $service->markFeatured($property);
    $this->assertSame('featured', $property->fresh()->feature_status);

    $service->toggleFeatured($property);
    $this->assertSame('unfeatured', $property->fresh()->feature_status);

    $service->toggleFeatured($property);
    $this->assertSame('featured', $property->fresh()->feature_status);
});

test('user can manage requires existing property information', function () {
    $owner = $this->makeUser([], 'User');
    $other = $this->makeUser([], 'User');
    $service = $this->app->make(PropertyVerificationService::class);

    $propertyWithInfo = $this->makeProperty([], $owner);
    $this->assertTrue($service->userCanManage($propertyWithInfo, $owner));
    $this->assertFalse($service->userCanManage($propertyWithInfo, $other));

    $propertyWithoutInfo = $this->makeProperty();
    $this->assertFalse($service->userCanManage($propertyWithoutInfo, $owner));
    $this->assertFalse($propertyWithoutInfo->information->exists);
});
