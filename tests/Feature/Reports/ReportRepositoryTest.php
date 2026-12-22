<?php

use App\Models\ContactMessage;
use App\Models\ManagerRequest;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyRequest;
use App\Models\PropertyStatus;
use App\Models\PropertySubCategory;
use App\Repositories\Reports\Contracts\ReportRepositoryInterface;
use App\Repositories\Reports\EloquentReportRepository;
use App\Models\Subscriber;

beforeEach(function () {
    $this->seedRoles();
});

test('interface is bound to eloquent implementation', function () {
    $this->assertInstanceOf(
        EloquentReportRepository::class,
        $this->app->make(ReportRepositoryInterface::class)
    );
});

test('report repository returns overview and grouped aggregates', function () {
    $superAdmin = $this->makeUser([], 'Super Admin');
    $manager = $this->makeUser([], 'Manager');
    $owner = $this->makeUser([], 'User');

    $category = new PropertyCategory;
    $category->name = 'Residential';
    $category->slug = 'residential';
    $category->status = 1;
    $category->save();

    $subCategory = new PropertySubCategory;
    $subCategory->name = 'Apartment';
    $subCategory->slug = 'apartment';
    $subCategory->status = 1;
    $subCategory->save();

    $saleStatus = new PropertyStatus;
    $saleStatus->title = 'For Sale';
    $saleStatus->slug = 'for-sale';
    $saleStatus->save();

    $base = [
        'property_category_id' => $category->id,
        'property_subcategory_id' => $subCategory->id,
        'property_status_id' => $saleStatus->id,
    ];

    $verifiedFeatured = $this->makeProperty(array_merge($base, [
        'title' => 'Verified Featured',
        'verify_status' => 'verified',
        'feature_status' => 'featured',
    ]), $owner);

    $this->makeProperty(array_merge($base, [
        'title' => 'Pending Verification',
        'verify_status' => 'pending',
        'feature_status' => 'unfeatured',
    ]), $owner);

    $this->makeProperty(array_merge($base, [
        'title' => 'Unverified Pending Feature',
        'verify_status' => 'unverified',
        'feature_status' => 'pending',
    ]), $owner);

    $this->makeProperty(array_merge($base, [
        'title' => 'Verified Unfeatured',
        'verify_status' => 'verified',
        'feature_status' => 'unfeatured',
    ]), $owner);

    $this->makeManagerRequest($verifiedFeatured, $owner, $manager, [
        'request_type' => 'create_manager',
        'isCompleted' => false,
    ]);
    $this->makeManagerRequest($verifiedFeatured, $owner, $manager, [
        'request_type' => 'update_manager',
        'isCompleted' => true,
    ]);

    $message = new ContactMessage;
    $message->name = 'Visitor';
    $message->email = 'visitor@example.test';
    $message->subject = 'Inquiry';
    $message->phone = '9800000000';
    $message->message = 'Tell me more';
    $message->save();

    $activeSubscriber = new Subscriber;
    $activeSubscriber->email = 'active@example.test';
    $activeSubscriber->token = 'active-token';
    $activeSubscriber->status = 1;
    $activeSubscriber->save();

    $inactiveSubscriber = new Subscriber;
    $inactiveSubscriber->email = 'inactive@example.test';
    $inactiveSubscriber->token = 'inactive-token';
    $inactiveSubscriber->status = 0;
    $inactiveSubscriber->save();

    $this->makeBlog(['isPublished' => 1]);
    $this->makeBlog(['isPublished' => 0]);

    $repository = $this->app->make(ReportRepositoryInterface::class);
    $overview = $repository->overview();

    $this->assertSame(4, $overview['properties_total']);
    $this->assertSame(2, $overview['properties_verified']);
    $this->assertSame(1, $overview['properties_unverified']);
    $this->assertSame(1, $overview['properties_pending_verification']);
    $this->assertSame(1, $overview['properties_featured']);
    $this->assertSame(1, $overview['properties_pending_featured']);
    $this->assertSame(2, $overview['properties_unfeatured']);
    $this->assertSame(3, $overview['users_total']);
    $this->assertSame(1, $overview['managers_total']);
    $this->assertSame(2, $overview['manager_requests_total']);
    $this->assertSame(1, $overview['manager_requests_pending']);
    $this->assertSame(1, $overview['manager_requests_completed']);
    $this->assertSame(1, $overview['contact_messages_total']);
    $this->assertSame(2, $overview['subscribers_total']);
    $this->assertSame(1, $overview['subscribers_active']);
    $this->assertSame(2, $overview['blogs_total']);
    $this->assertSame(1, $overview['blogs_published']);
    $this->assertSame(1, $overview['blogs_draft']);
    $this->assertSame(0, $overview['property_requests_total']);
    $this->assertSame(0, $overview['favourites_total']);

    $verification = $repository->propertyVerificationSummary();
    ksort($verification);
    $this->assertSame([
        'pending' => 1,
        'unverified' => 1,
        'verified' => 2,
    ], $verification);

    $featured = $repository->propertyFeaturedSummary();
    ksort($featured);
    $this->assertSame([
        'featured' => 1,
        'pending' => 1,
        'unfeatured' => 2,
    ], $featured);

    $bySaleStatus = $repository->propertiesBySaleStatus();
    $this->assertCount(1, $bySaleStatus);
    $this->assertSame('For Sale', $bySaleStatus->first()->title);
    $this->assertSame(4, (int) $bySaleStatus->first()->total);

    $byCategory = $repository->propertiesByCategory();
    $this->assertCount(1, $byCategory);
    $this->assertSame('Residential', $byCategory->first()->name);
    $this->assertSame(4, (int) $byCategory->first()->total);

    $bySubCategory = $repository->propertiesBySubCategory();
    $this->assertCount(1, $bySubCategory);
    $this->assertSame('Apartment', $bySubCategory->first()->name);
    $this->assertSame(4, (int) $bySubCategory->first()->total);

    $usersByRole = $repository->usersByRole()->keyBy('name');
    $this->assertSame(1, $usersByRole['Manager']['total']);
    $this->assertSame(1, $usersByRole['User']['total']);
    $this->assertSame(1, $usersByRole['Super Admin']['total']);
    $this->assertSame(0, $usersByRole['Blogger']['total']);

    $requestsByType = $repository->managerRequestsByType()->keyBy('request_type');
    $this->assertSame(1, $requestsByType['create_manager']['total']);
    $this->assertSame(1, $requestsByType['update_manager']['total']);

    $this->assertCount(2, $repository->latestProperties(2));
    $this->assertCount(2, $repository->latestManagerRequests(2));
    $this->assertCount(1, $repository->latestContactMessages(5));
    $this->assertInstanceOf(Property::class, $repository->latestProperties(1)->first());
    $this->assertInstanceOf(ManagerRequest::class, $repository->latestManagerRequests(1)->first());
    $this->assertInstanceOf(ContactMessage::class, $repository->latestContactMessages(1)->first());

    $propertyRequest = new PropertyRequest;
    $propertyRequest->property_id = $verifiedFeatured->id;
    $propertyRequest->name = 'Enquiry Visitor';
    $propertyRequest->email = 'enquiry@example.test';
    $propertyRequest->phone = '9800000000';
    $propertyRequest->message = 'Is this available?';
    $propertyRequest->save();

    $this->assertSame(1, $repository->overview()['property_requests_total']);
    $this->assertCount(1, $repository->latestPropertyRequests(5));
    $this->assertSame($verifiedFeatured->id, $repository->latestPropertyRequests(1)->first()->property->id);
    $this->assertCount(3, $repository->latestUsers(5));
    $this->assertTrue($repository->latestUsers(1)->first()->relationLoaded('roles'));
});
