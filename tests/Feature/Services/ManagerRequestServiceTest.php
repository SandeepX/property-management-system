<?php

use App\Models\ManagerRequest;
use App\Notifications\ManagerRequestNotification;
use App\Models\PropertyMoreInformation;
use App\Services\ManagerRequestService;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    $this->seedRoles();
    Notification::fake();
});

test('owner can request a manager by role name', function () {
    $admin = $this->makeUser([], 'Super Admin');
    $owner = $this->makeUser([], 'User');
    $manager = $this->makeUser([], 'Manager');
    $property = $this->makeProperty(['verify_status' => 'verified'], $owner);

    $service = $this->app->make(ManagerRequestService::class);
    $result = $service->requestManagerForOwner([
        'property_id' => $property->id,
        'manager_email' => $manager->email,
    ], $owner);

    $this->assertTrue($result['ok']);
    $this->assertStringContainsString($manager->name, $result['message']);

    $information = PropertyMoreInformation::where('property_id', $property->id)->firstOrFail();
    $this->assertSame($manager->id, (int) $information->manager_id);
    $this->assertFalse((bool) $information->isApprovedManager);

    $request = ManagerRequest::where('property_id', $property->id)->firstOrFail();
    $this->assertSame($owner->id, (int) $request->user_id);
    $this->assertSame($manager->id, (int) $request->manager_id);
    $this->assertSame('create_manager', $request->request_type);
    $this->assertFalse((bool) $request->isCompleted);

    Notification::assertSentTo($admin, ManagerRequestNotification::class);
});

test('request manager rejects non manager and unverified property', function () {
    $owner = $this->makeUser([], 'User');
    $notManager = $this->makeUser([], 'User');
    $manager = $this->makeUser([], 'Manager');
    $service = $this->app->make(ManagerRequestService::class);

    $verifiedProperty = $this->makeProperty(['verify_status' => 'verified'], $owner);
    $invalidEmail = $service->requestManagerForOwner([
        'property_id' => $verifiedProperty->id,
        'manager_email' => $notManager->email,
    ], $owner);
    $this->assertFalse($invalidEmail['ok']);
    $this->assertStringContainsString('valid manager email', $invalidEmail['message']);

    $unverifiedProperty = $this->makeProperty(['verify_status' => 'unverified'], $owner);
    $unverified = $service->requestManager($unverifiedProperty, $owner, $manager->email, true);
    $this->assertFalse($unverified['ok']);
    $this->assertSame('Please verify your property first.', $unverified['message']);

    // The web flow does not require an already verified property.
    $web = $service->requestManagerForWeb($unverifiedProperty, $owner, $manager->email);
    $this->assertTrue($web['ok']);
    $this->assertDatabaseHas('manager_requests', [
        'property_id' => $unverifiedProperty->id,
        'request_type' => 'create_manager',
    ]);
});

test('update manager and already manager guard', function () {
    $owner = $this->makeUser([], 'User');
    $manager = $this->makeUser([], 'Manager');
    $newManager = $this->makeUser([], 'Manager');
    $property = $this->makeProperty(['verify_status' => 'verified'], $owner);
    $property->information->manager_id = $manager->id;
    $property->information->save();

    $service = $this->app->make(ManagerRequestService::class);

    $same = $service->updateManagerForWeb($property, $owner, $manager->email);
    $this->assertFalse($same['ok']);
    $this->assertStringContainsString('Already A Manager', $same['message']);

    $updated = $service->editManagerForOwner([
        'property_id' => $property->id,
        'manager_email' => $newManager->email,
    ], $owner);
    $this->assertTrue($updated['ok']);
    $this->assertStringContainsString('Requested To Be New Manager', $updated['message']);

    $information = $property->information()->first();
    $this->assertSame($newManager->id, (int) $information->manager_id);

    $request = ManagerRequest::where('property_id', $property->id)->firstOrFail();
    $this->assertSame('update_manager', $request->request_type);
    $this->assertSame($newManager->id, (int) $request->manager_id);
});

test('delete manager request and completion', function () {
    $owner = $this->makeUser([], 'User');
    $manager = $this->makeUser([], 'Manager');
    $property = $this->makeProperty(['verify_status' => 'verified'], $owner, [
        'manager_id' => $manager->id,
        'isApprovedManager' => true,
    ]);

    $service = $this->app->make(ManagerRequestService::class);

    $result = $service->deleteManagerForOwner($property->id, $owner);
    $this->assertTrue($result['ok']);
    $this->assertFalse((bool) $property->information()->first()->isApprovedManager);

    $request = ManagerRequest::where('property_id', $property->id)->firstOrFail();
    $this->assertSame('delete_manager', $request->request_type);

    $completed = $service->completeRequest($request, true);
    $this->assertTrue($completed['ok']);
    $this->assertSame('Request Completed', $completed['message']);
    $this->assertDatabaseMissing('manager_requests', ['id' => $request->id]);
    $this->assertNull($property->information()->first()->manager_id);
});

test('complete and reopen manager request', function () {
    $owner = $this->makeUser([], 'User');
    $manager = $this->makeUser([], 'Manager');
    $property = $this->makeProperty(['verify_status' => 'verified'], $owner, [
        'manager_id' => $manager->id,
        'isApprovedManager' => false,
    ]);
    $request = $this->makeManagerRequest($property, $owner, $manager, [
        'request_type' => 'update_manager',
        'isCompleted' => false,
    ]);

    $service = $this->app->make(ManagerRequestService::class);

    $completed = $service->completeRequest($request, true);
    $this->assertTrue($completed['ok']);
    $this->assertTrue((bool) $request->fresh()->isCompleted);
    $this->assertTrue((bool) $property->information()->first()->isApprovedManager);

    $reopened = $service->completeRequest($request, false);
    $this->assertTrue($reopened['ok']);
    $this->assertFalse((bool) $request->fresh()->isCompleted);
    $this->assertFalse((bool) $property->information()->first()->isApprovedManager);
});

test('complete request fails when property information is missing', function () {
    $owner = $this->makeUser([], 'User');
    $manager = $this->makeUser([], 'Manager');
    $propertyWithoutInfo = $this->makeProperty();
    $request = $this->makeManagerRequest($propertyWithoutInfo, $owner, $manager);

    $service = $this->app->make(ManagerRequestService::class);
    $result = $service->completeRequest($request, true);

    $this->assertFalse($result['ok']);
    $this->assertSame('Property Not Found', $result['message']);
});
