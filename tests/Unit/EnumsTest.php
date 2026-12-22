<?php

use App\Enums\ActiveStatus;
use App\Enums\ManagerRequestType;
use App\Enums\PropertyFeaturedStatus;
use App\Enums\PropertyVerificationStatus;
use App\Enums\PublishStatus;
use App\Enums\UserManagerStatus;
use App\Models\ManagerRequest;
use App\Models\Property;

test('property verification status enum helpers', function () {
    $this->assertSame(['verified', 'pending', 'unverified'], PropertyVerificationStatus::values());
    $this->assertSame('Verified', PropertyVerificationStatus::Verified->label());
    $this->assertSame('success', PropertyVerificationStatus::Verified->color());
    $this->assertSame('pending', PropertyVerificationStatus::tryFrom('pending')->value);
    $this->assertArrayHasKey('unverified', PropertyVerificationStatus::options());
});

test('property featured status enum helpers', function () {
    $this->assertSame(['featured', 'pending', 'unfeatured'], PropertyFeaturedStatus::values());
    $this->assertSame('Pending Feature Request', PropertyFeaturedStatus::Pending->label());
    $this->assertSame('warning', PropertyFeaturedStatus::Pending->color());
    $this->assertSame('Unfeatured', PropertyFeaturedStatus::options()['unfeatured']);
});

test('active and publish status enum helpers', function () {
    $this->assertTrue(ActiveStatus::Active->toBool());
    $this->assertFalse(ActiveStatus::Inactive->toBool());
    $this->assertSame(ActiveStatus::Active, ActiveStatus::fromBool(true));
    $this->assertSame(ActiveStatus::Inactive, ActiveStatus::fromBool(false));
    $this->assertSame([0, 1], ActiveStatus::values());

    $this->assertTrue(PublishStatus::Published->toBool());
    $this->assertSame(PublishStatus::Draft, PublishStatus::fromBool(false));
    $this->assertSame('Published', PublishStatus::options()[1]);
    $this->assertSame([0, 1], PublishStatus::values());
});

test('manager request type and user manager status enums', function () {
    $this->assertSame(['create_manager', 'update_manager', 'delete_manager'], ManagerRequestType::values());
    $this->assertSame('Assign Manager', ManagerRequestType::CreateManager->label());
    $this->assertStringContainsString('remove a manager', ManagerRequestType::DeleteManager->message());

    $this->assertSame(['yes', 'pending', 'no'], UserManagerStatus::values());
    $this->assertSame('Pending Request', UserManagerStatus::Pending->label());
    $this->assertSame('Manager', UserManagerStatus::options()['yes']);
});

test('models expose safe enum helpers', function () {
    $property = new Property;
    $property->verify_status = 'verified';
    $property->feature_status = 'featured';
    $this->assertSame(PropertyVerificationStatus::Verified, $property->verificationStatus());
    $this->assertSame(PropertyFeaturedStatus::Featured, $property->featuredStatus());

    $property->verify_status = 'not-a-status';
    $property->feature_status = 'not-a-status';
    $this->assertSame(PropertyVerificationStatus::Unverified, $property->verificationStatus());
    $this->assertSame(PropertyFeaturedStatus::Unfeatured, $property->featuredStatus());

    $request = new ManagerRequest;
    $request->request_type = 'update_manager';
    $this->assertSame(ManagerRequestType::UpdateManager, $request->requestType());

    $request->request_type = 'bogus';
    $this->assertNull($request->requestType());
});
