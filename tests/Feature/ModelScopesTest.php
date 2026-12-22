<?php

use App\Models\Blog;
use App\Enums\ManagerRequestType;
use App\Models\ManagerRequest;
use App\Models\NewsLetter;
use App\Models\Property;
use App\Models\PropertyAddress;
use App\Models\PropertyFeature;
use App\Models\User;

beforeEach(function () {
    $this->seedRoles();
});

test('property verification and featured scopes', function () {
    $owner = $this->makeUser([], 'User');

    $verified = $this->makeProperty([
        'verify_status' => 'verified',
        'feature_status' => 'featured',
    ], $owner);

    $pending = $this->makeProperty([
        'verify_status' => 'pending',
        'feature_status' => 'pending',
    ], $owner);

    $unverified = $this->makeProperty([
        'verify_status' => 'unverified',
        'feature_status' => 'unfeatured',
    ], $owner);

    $this->assertSame([$verified->id], Property::verified()->pluck('id')->all());
    $this->assertSame([$pending->id], Property::pendingVerification()->pluck('id')->all());
    $this->assertSame([$unverified->id], Property::unverified()->pluck('id')->all());
    $this->assertSame([$verified->id], Property::featured()->pluck('id')->all());
    $this->assertSame([$pending->id], Property::pendingFeature()->pluck('id')->all());
    $this->assertSame([$unverified->id], Property::unfeatured()->pluck('id')->all());
});

test('property location taxonomy and range scopes', function () {
    $owner = $this->makeUser([], 'User');
    $location = $this->makeLocation();

    $property = $this->makeProperty([
        'price' => 500000,
        'area_size' => 1200,
        'bedrooms' => 3,
        'bathrooms' => 2,
        'title' => 'Scoped Lakeside Villa',
    ], $owner);

    $other = $this->makeProperty([
        'price' => 900000,
        'area_size' => 3000,
        'bedrooms' => 5,
        'bathrooms' => 4,
        'title' => 'Other Hill House',
    ], $owner);

    PropertyAddress::insert([
        [
            'property_id' => $property->id,
            'address' => 'Lakeside Road',
            'latitude' => '27.7',
            'longitude' => '85.3',
            'province_id' => $location['province']->id,
            'district_id' => $location['district']->id,
            'municipality_id' => $location['municipal']->id,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'property_id' => $other->id,
            'address' => 'Hill Road',
            'latitude' => '27.8',
            'longitude' => '85.4',
            'province_id' => $location['province']->id,
            'district_id' => $location['district']->id,
            'municipality_id' => $location['municipal']->id,
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);

    $this->assertSame(
        [$property->id],
        Property::bySaleStatus($property->property_status_id)->pluck('id')->all()
    );
    $this->assertSame(
        [$property->id],
        Property::byCategory($property->property_category_id)->pluck('id')->all()
    );
    $this->assertSame(
        [$property->id],
        Property::bySubCategory($property->property_subcategory_id)->pluck('id')->all()
    );
    $this->assertSame(
        [$property->id],
        Property::withBedrooms(3)->withBathrooms(2)->pluck('id')->all()
    );
    $this->assertSame(
        [$property->id],
        Property::priceBetween(400000, 600000)->pluck('id')->all()
    );
    $this->assertSame(
        [$other->id],
        Property::areaBetween(2000, 4000)->pluck('id')->all()
    );
    $this->assertSame(
        [$property->id],
        Property::inMunicipality($location['municipal']->id)
            ->search('Scoped Lakeside')
            ->pluck('id')
            ->all()
    );
    $this->assertSame(
        [$other->id],
        Property::titleLike('Other Hill')->pluck('id')->all()
    );
    $ownerProperties = Property::ownedBy($owner->id)->pluck('id')->all();
    $this->assertEqualsCanonicalizing([$property->id, $other->id], $ownerProperties);

    $withoutManager = Property::withoutManager()->pluck('id')->all();
    $this->assertEqualsCanonicalizing([$property->id, $other->id], $withoutManager);
});

test('property ownership manager and feature scopes', function () {
    $owner = $this->makeUser([], 'User');
    $otherOwner = $this->makeUser([], 'User');
    $manager = $this->makeUser([], 'Manager');

    $managedProperty = $this->makeProperty([], $owner, [
        'manager_id' => $manager->id,
        'isApprovedManager' => false,
    ]);

    $approvedProperty = $this->makeProperty([], $owner, [
        'manager_id' => $manager->id,
        'isApprovedManager' => true,
    ]);

    $unmanagedProperty = $this->makeProperty([], $otherOwner);

    $feature = new PropertyFeature;
    $feature->title = 'Swimming Pool';
    $feature->slug = 'swimming-pool';
    $feature->save();

    $otherFeature = new PropertyFeature;
    $otherFeature->title = 'Garage';
    $otherFeature->slug = 'garage';
    $otherFeature->save();

    $managedProperty->propertyFeatures()->attach([$feature->id, $otherFeature->id]);
    $approvedProperty->propertyFeatures()->attach([$feature->id]);

    $this->assertEqualsCanonicalizing(
        [$managedProperty->id, $approvedProperty->id],
        Property::ownedBy($owner->id)->pluck('id')->all()
    );
    $this->assertSame(
        [$unmanagedProperty->id],
        Property::ownedBy($otherOwner->id)->pluck('id')->all()
    );
    $this->assertSame(
        [$approvedProperty->id],
        Property::managedBy($manager->id, true)->pluck('id')->all()
    );
    $this->assertEqualsCanonicalizing(
        [$managedProperty->id, $approvedProperty->id],
        Property::hasManager()->pluck('id')->all()
    );
    $this->assertSame(
        [$unmanagedProperty->id],
        Property::withoutManager()->pluck('id')->all()
    );
    $this->assertSame(
        [$managedProperty->id],
        Property::withFeatures([$feature->id, $otherFeature->id])->pluck('id')->all()
    );
});

test('user scopes use role names and enum values', function () {
    $activeUser = $this->makeUser(['status' => 1], 'User');
    $inactiveUser = $this->makeUser(['status' => 0], 'User');
    $manager = $this->makeUser(['manager_status' => 'pending'], 'Manager');
    $superAdmin = $this->makeUser([], 'Super Admin');

    $this->assertSame([$activeUser->id, $manager->id, $superAdmin->id], User::active()->orderBy('id')->pluck('id')->all());
    $this->assertSame([$manager->id], User::managers()->pluck('id')->all());
    $this->assertSame([$superAdmin->id], User::superAdmins()->pluck('id')->all());
    $this->assertSame([$manager->id], User::pendingManagerRequests()->pluck('id')->all());
    $this->assertNotContains($inactiveUser->id, User::active()->pluck('id')->all());
});

test('manager request blog and newsletter scopes', function () {
    $owner = $this->makeUser([], 'User');
    $manager = $this->makeUser([], 'Manager');
    $property = $this->makeProperty([], $owner);

    $pendingRequest = $this->makeManagerRequest($property, $owner, $manager, [
        'request_type' => 'create_manager',
        'isCompleted' => false,
    ]);
    $completedRequest = $this->makeManagerRequest($property, $owner, $manager, [
        'request_type' => 'update_manager',
        'isCompleted' => true,
    ]);

    $this->assertSame([$pendingRequest->id], ManagerRequest::incomplete()->pluck('id')->all());
    $this->assertSame([$completedRequest->id], ManagerRequest::completed()->pluck('id')->all());
    $this->assertSame([$pendingRequest->id], ManagerRequest::ofType('create_manager')->pluck('id')->all());
    $this->assertSame([$completedRequest->id], ManagerRequest::ofType(ManagerRequestType::UpdateManager)->pluck('id')->all());
    $this->assertSame([$pendingRequest->id], ManagerRequest::forProperty($property->id)->forUser($owner->id)->forManager($manager->id)->incomplete()->pluck('id')->all());

    $published = $this->makeBlog(['isPublished' => 1, 'title' => 'Published Story', 'slug' => 'published-story']);
    $draft = $this->makeBlog(['isPublished' => 0, 'title' => 'Draft Story', 'slug' => 'draft-story']);

    $this->assertSame([$published->id], Blog::published()->pluck('id')->all());
    $this->assertSame([$draft->id], Blog::draft()->pluck('id')->all());
    $this->assertSame([$published->id], Blog::byCategory($published->category_id)->pluck('id')->all());
    $this->assertSame([$draft->id], Blog::search('Draft Story')->pluck('id')->all());

    $publishedNewsletter = new NewsLetter;
    $publishedNewsletter->title = 'Published Letter';
    $publishedNewsletter->body = 'Hello';
    $publishedNewsletter->isPublished = 1;
    $publishedNewsletter->save();

    $draftNewsletter = new NewsLetter;
    $draftNewsletter->title = 'Draft Letter';
    $draftNewsletter->body = 'Hello later';
    $draftNewsletter->isPublished = 0;
    $draftNewsletter->save();

    $this->assertSame([$publishedNewsletter->id], NewsLetter::published()->pluck('id')->all());
    $this->assertSame([$draftNewsletter->id], NewsLetter::draft()->pluck('id')->all());
});
