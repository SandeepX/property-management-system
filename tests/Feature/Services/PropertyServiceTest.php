<?php

use App\Enums\PropertyVerificationStatus;
use App\Http\Resources\PropertyResource;
use App\Notifications\PropertyVerificationRequestNotification;
use App\Models\Property;
use App\Models\PropertyAddress;
use App\Models\PropertyDocument;
use App\Models\PropertyFeature;
use App\Services\PropertyService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    $this->seedRoles();
    Notification::fake();
    Mail::fake();
});

test('api create forces verified status and creates information and address', function () {
    $owner = $this->makeUser([], 'User');
    $this->actingAs($owner);
    $taxonomy = $this->makeTaxonomy();

    $feature = new PropertyFeature;
    $feature->title = 'Pool';
    $feature->slug = 'pool';
    $feature->save();

    $service = $this->app->make(PropertyService::class);
    $result = $service->saveApiProperty($this->apiPayload(
        $taxonomy['category']->id,
        $taxonomy['subcategory']->id,
        $taxonomy['status']->id,
        ['property_features' => [$feature->id]]
    ), false);

    $this->assertInstanceOf(PropertyResource::class, $result);

    $property = Property::where('title', 'Api Garden House')->firstOrFail();
    $this->assertSame(PropertyVerificationStatus::Verified->value, $property->verify_status);
    $this->assertTrue((bool) $property->status);
    $this->assertSame($taxonomy['category']->id, $property->property_category_id);
    $this->assertSame(json_encode(['Parking', 'Garden']), $property->additional_features);

    $this->assertDatabaseHas('property_more_information', [
        'property_id' => $property->id,
        'user_id' => $owner->id,
        'owner_name' => 'Owner Name',
    ]);
    $this->assertDatabaseHas('property_addresses', [
        'property_id' => $property->id,
        'address' => 'Street 1',
        'province_id' => $property->address->province_id,
    ]);
    $this->assertTrue($property->propertyFeatures()->where('feature_id', $feature->id)->exists());
});

test('api update requires owner or manager and forces verified', function () {
    $owner = $this->makeUser([], 'User');
    $manager = $this->makeUser([], 'Manager');
    $stranger = $this->makeUser([], 'User');
    $taxonomy = $this->makeTaxonomy();

    $property = $this->makeProperty([
        'verify_status' => 'pending',
        'property_category_id' => $taxonomy['category']->id,
        'property_subcategory_id' => $taxonomy['subcategory']->id,
        'property_status_id' => $taxonomy['status']->id,
    ], $owner, ['manager_id' => $manager->id]);

    $service = $this->app->make(PropertyService::class);

    $this->actingAs($stranger);
    $denied = $service->saveApiProperty(['property_id' => $property->id] + $this->apiPayload(
        $taxonomy['category']->id,
        $taxonomy['subcategory']->id,
        $taxonomy['status']->id,
        ['title' => 'updated title']
    ), true);
    $this->assertSame(404, $denied->getData(true)['code']);
    $this->assertTrue($denied->getData(true)['error']);
    $this->assertSame('pending', $property->fresh()->verify_status);

    $this->actingAs($manager);
    $updated = $service->saveApiProperty(['property_id' => $property->id] + $this->apiPayload(
        $taxonomy['category']->id,
        $taxonomy['subcategory']->id,
        $taxonomy['status']->id,
        ['title' => 'updated title']
    ), true);

    $this->assertInstanceOf(PropertyResource::class, $updated);
    $property->refresh();
    $this->assertSame('Updated Title', $property->title);
    $this->assertSame(PropertyVerificationStatus::Verified->value, $property->verify_status);
});

test('web store and update keep property verified', function () {
    $owner = $this->makeUser([], 'User');
    $taxonomy = $this->makeTaxonomy();
    $service = $this->app->make(PropertyService::class);

    $property = $service->storeWebProperty(
        $this->webPayload($taxonomy, [
            'additional_features' => ['Solar', '', 'Water'],
        ]),
        $owner
    );

    $this->assertSame(PropertyVerificationStatus::Verified->value, $property->verify_status);
    $this->assertSame('Web Family House', $property->title);
    $this->assertSame(json_encode(['Solar', 'Water']), $property->additional_features);
    $this->assertSame(3, (int) $property->bedrooms);
    $this->assertDatabaseHas('property_more_information', [
        'property_id' => $property->id,
        'user_id' => $owner->id,
        'owner_name' => 'Web Owner',
    ]);
    $this->assertDatabaseHas('property_addresses', [
        'property_id' => $property->id,
        'address' => 'Web Street',
    ]);

    $property->verify_status = 'pending';
    $property->save();

    $updated = $service->updateWebProperty($property, $this->webPayload($taxonomy, [
        'title' => 'updated web house',
    ]));

    $this->assertSame('Updated Web House', $updated->title);
    $this->assertSame(PropertyVerificationStatus::Verified->value, $updated->fresh()->verify_status);
});

test('frontend information update marks property pending', function () {
    $admin = $this->makeUser([], 'Super Admin');
    $owner = $this->makeUser([], 'User');
    $property = $this->makeProperty(['verify_status' => 'verified'], $owner);

    $service = $this->app->make(PropertyService::class);
    $service->updateFrontendPropertyInformation($property, [
        'owner_name' => 'Updated Owner',
        'owner_address' => 'Updated Address',
        'owner_contact' => '9801111111',
        'private_note' => 'Private note',
    ], $owner);

    $property->refresh();
    $this->assertSame('pending', $property->verify_status);
    $this->assertSame('Updated Owner', $property->information->owner_name);
    Notification::assertSentTo($admin, PropertyVerificationRequestNotification::class);
});

test('web review is stored and sanitized', function () {
    $owner = $this->makeUser([], 'User');
    $reviewer = $this->makeUser([], 'User');
    $property = $this->makeProperty([], $owner);
    $service = $this->app->make(PropertyService::class);

    $review = $service->storeWebReview($property, [
        'client_message' => '<script>Great place</script>',
        'rating' => 5,
    ], $reviewer);

    $this->assertSame('Great place', $review->client_message);
    $this->assertSame($property->id, $review->property_id);
    $this->assertSame($reviewer->id, $review->user_id);
    $this->assertSame(0, (int) $review->status);
});

test('home search preserves legacy range semantics', function () {
    $location = $this->makeLocation();
    $taxonomy = $this->makeTaxonomy();
    $base = [
        'property_category_id' => $taxonomy['category']->id,
        'property_subcategory_id' => $taxonomy['subcategory']->id,
        'property_status_id' => $taxonomy['status']->id,
    ];
    $cheap = $this->makeProperty(array_merge($base, ['title' => 'Cheap House', 'price' => 100000]), $this->makeUser([], 'User'));
    $expensive = $this->makeProperty(array_merge($base, ['title' => 'Expensive House', 'price' => 900000]), $this->makeUser([], 'User'));
    $unverified = $this->makeProperty(array_merge($base, ['title' => 'Unverified House', 'price' => 200000, 'verify_status' => 'unverified']));

    foreach ([$cheap, $expensive, $unverified] as $property) {
        $address = new PropertyAddress;
        $address->property_id = $property->id;
        $address->address = 'Search Street';
        $address->latitude = '27.7';
        $address->longitude = '85.3';
        $address->province_id = $location['province']->id;
        $address->district_id = $location['district']->id;
        $address->municipality_id = $location['municipal']->id;
        $address->save();
    }

    $service = $this->app->make(PropertyService::class);

    $onlyMin = $service->homeSearch(['min_price' => 500000, 'municipal' => $location['municipal']->id]);
    $this->assertEqualsCanonicalizing([$cheap->id, $expensive->id], $onlyMin->pluck('id')->all());

    $fullRange = $service->homeSearch([
        'min_price' => 500000,
        'max_price' => 1000000,
        'municipal' => $location['municipal']->id,
    ]);
    $this->assertSame([$expensive->id], $fullRange->pluck('id')->all());

    $typed = $service->homeSearch([
        'property_type' => $taxonomy['subcategory']->id,
        'municipal' => $location['municipal']->id,
    ]);
    $this->assertEqualsCanonicalizing([$cheap->id, $expensive->id], $typed->pluck('id')->all());
});

test('advance search preserves legacy verified sort quirk', function () {
    $owner = $this->makeUser([], 'User');
    $verified = $this->makeProperty(['title' => 'Verified Search', 'price' => 300000], $owner);
    $unverified = $this->makeProperty(['title' => 'Unverified Search', 'price' => 400000, 'verify_status' => 'unverified'], $owner);
    $pending = $this->makeProperty(['title' => 'Pending Search', 'price' => 100000, 'verify_status' => 'pending'], $owner);

    $service = $this->app->make(PropertyService::class);

    $default = $service->advanceSearch([]);
    $this->assertSame(1, $default->total());
    $this->assertSame($verified->id, $default->items()[0]->id);

    $newest = $service->advanceSearch(['sort_by' => 'newest']);
    $this->assertEqualsCanonicalizing([$verified->id, $unverified->id, $pending->id], collect($newest->items())->pluck('id')->all());

    $priced = $service->advanceSearch([
        'sort_by' => 'low_to_high',
        'min_price' => 200000,
        'max_price' => 500000,
    ]);
    $this->assertEqualsCanonicalizing([$verified->id, $unverified->id], collect($priced->items())->pluck('id')->all());
    $this->assertSame($verified->id, $priced->items()[0]->id);

    $onlyMin = $service->advanceSearch(['sort_by' => 'newest', 'min_price' => 350000]);
    $this->assertSame(3, $onlyMin->total());
});

test('filter properties uses scopes and returns resource collection', function () {
    $owner = $this->makeUser([], 'User');
    $matching = $this->makeProperty([
        'title' => 'Filter Match',
        'price' => 300000,
        'bedrooms' => 2,
        'bathrooms' => 1,
    ], $owner);
    $this->makeProperty(['title' => 'Too Expensive', 'price' => 900000, 'bedrooms' => 2, 'bathrooms' => 1], $owner);
    $this->makeProperty(['title' => 'Unverified Match', 'price' => 300000, 'bedrooms' => 2, 'bathrooms' => 1, 'verify_status' => 'unverified'], $owner);

    $service = $this->app->make(PropertyService::class);
    $result = $service->filterProperties([
        'min_price' => 200000,
        'max_price' => 400000,
        'bedrooms' => 2,
        'bathrooms' => 1,
        'status' => $matching->property_status_id,
        'type' => $matching->property_subcategory_id,
    ]);

    $data = $result->response()->getData(true);
    $this->assertCount(1, $data['data']);
    $this->assertSame('Filter Match', $data['data'][0]['title']);
});

test('calculate emi and property management helpers', function () {
    $owner = $this->makeUser([], 'User');
    $manager = $this->makeUser([], 'Manager');
    $other = $this->makeUser([], 'User');
    $property = $this->makeProperty([], $owner, [
        'manager_id' => $manager->id,
        'isApprovedManager' => true,
    ]);
    $otherProperty = $this->makeProperty([], $other);
    $noInfoProperty = $this->makeProperty();

    $service = $this->app->make(PropertyService::class);

    $emi = $service->calculateEmi([
        'total_amount' => 1000000,
        'interest_rate' => 12,
        'period' => 12,
        'down_payment' => 200000,
    ]);
    $principal = 800000;
    $monthlyRate = 0.01;
    $factor = pow(1 + $monthlyRate, 12);
    $expected = $principal * $monthlyRate * $factor / ($factor - 1);
    $this->assertEqualsWithDelta($expected, $emi['emi'], 0.001);

    $zeroInterest = $service->calculateEmi([
        'total_amount' => 1000,
        'interest_rate' => 0,
        'period' => 10,
        'down_payment' => 0,
    ]);
    $this->assertEqualsWithDelta(100.0, $zeroInterest['emi'], 0.001);

    $this->assertTrue($service->canManageProperty($property, $owner));
    $this->assertTrue($service->canManageProperty($property, $manager));
    $this->assertFalse($service->canManageProperty($property, $other));
    $this->assertFalse($service->canManageProperty($noInfoProperty, $owner));

    $paginator = $service->userProperties($owner, 10);
    $this->assertSame(1, $paginator->total());
    $this->assertSame($property->id, $paginator->items()[0]->id);

    $this->assertSame($property->id, $service->managedPropertiesFor($manager, 10)->items()[0]->id ?? null);
    $this->assertSame(1, $service->managedPropertiesFor($manager, 10)->total());

    $dashboard = $service->managerDashboard($owner);
    $this->assertCount(0, $dashboard['userPropertiesWithOutManager']);
    $this->assertCount(1, $dashboard['userPropertiesWithManager']);
    $this->assertCount(1, $dashboard['managers']);
    $this->assertSame($manager->id, $dashboard['managers'][0]->id);
    $this->assertGreaterThanOrEqual(1, $otherProperty->id);
});

test('document column delete whitelists columns', function () {
    $owner = $this->makeUser([], 'User');
    $property = $this->makeProperty([], $owner);

    $document = new PropertyDocument;
    $document->property_id = $property->id;
    $document->lal_purja = 'lal.jpg';
    $document->blueprint = 'blueprint.jpg';
    $document->save();

    $service = $this->app->make(PropertyService::class);
    $service->deleteDocumentColumn($document, 'not_allowed');
    $this->assertSame('lal.jpg', $document->fresh()->lal_purja);

    $service->deleteDocumentColumn($document, 'lal_purja');
    $document->refresh();
    $this->assertNull($document->lal_purja);
    $this->assertSame('blueprint.jpg', $document->blueprint);
    $this->assertGreaterThan(0, $property->id);
});
