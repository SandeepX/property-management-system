<?php

use App\Http\Resources\Collection\ManagerCollection;
use App\Http\Resources\Collection\MinimalPropertyCollection;
use App\Http\Resources\UserResource;
use App\Notifications\RequestToBeManager;
use App\Notifications\UserRegisteredNotification;
use App\Services\AuthService;
use App\Services\UserService;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->seedRoles();
    Mail::fake();
    Notification::fake();
});

test('web registration and confirmation flow', function () {
    $admin = $this->makeUser([], 'Super Admin');
    $location = $this->makeLocation();
    $service = $this->app->make(AuthService::class);

    $user = $service->registerFrontend([
        'name' => 'jane doe',
        'email' => 'JANE@Example.Test',
        'password' => 'secret123',
        'province' => $location['province']->id,
        'district' => $location['district']->id,
        'municipal' => $location['municipal']->id,
        'address' => 'kathmandu',
        'phone' => '9800000001',
    ]);

    $this->assertSame('Jane Doe', $user->name);
    $this->assertSame('jane@example.test', $user->email);
    $this->assertSame('Kathmandu', $user->address);
    $this->assertFalse((bool) $user->status);
    $this->assertNotNull($user->token);
    $this->assertTrue($user->hasRole('User'));
    $this->assertTrue(Hash::check('secret123', $user->password));

    $confirmed = $service->confirmRegistration($user->id, $user->token);

    $this->assertTrue((bool) $confirmed->status);
    $this->assertNull($confirmed->token);
    $this->assertNotNull($confirmed->email_verified_at);
    Notification::assertSentTo($admin, UserRegisteredNotification::class);
});

test('social user is created and reused', function () {
    $service = $this->app->make(AuthService::class);

    $googleUser = (object) [
        'id' => 'google-123',
        'name' => 'Social Person',
        'email' => 'social@example.test',
        'avatar' => null,
    ];

    $created = $service->findOrCreateSocialUser($googleUser, 'google');

    $this->assertSame('Social Person', $created->name);
    $this->assertSame('google', $created->provider);
    $this->assertSame('google-123', $created->provider_id);
    $this->assertTrue((bool) $created->status);
    $this->assertTrue($created->hasRole('User'));

    $facebookUser = (object) [
        'id' => 'facebook-456',
        'name' => 'Social Person Updated',
        'email' => 'social@example.test',
        'avatar' => null,
    ];

    $reused = $service->findOrCreateSocialUser($facebookUser, 'facebook');

    $this->assertSame($created->id, $reused->id);
    $this->assertSame('facebook', $reused->provider);
    $this->assertSame('facebook-456', $reused->provider_id);
    $this->assertSame(1, User::where('email', 'social@example.test')->count());
});

test('web login only allows active users', function () {
    $active = $this->makeUser(['email' => 'active@example.test'], 'User');
    $inactive = $this->makeUser(['email' => 'inactive@example.test', 'status' => 0], 'User');
    $service = $this->app->make(AuthService::class);

    $this->assertFalse($service->attemptWebLogin([
        'email' => $inactive->email,
        'password' => 'password123',
    ]));

    $this->assertFalse($service->attemptWebLogin([
        'email' => $active->email,
        'password' => 'wrong-password',
    ]));

    $this->assertTrue($service->attemptWebLogin([
        'email' => $active->email,
        'password' => 'password123',
    ]));
    $this->assertTrue(Auth::check());

    $service->logoutWeb();
    $this->assertFalse(Auth::check());
});

test('provider login creates and updates users', function () {
    $service = $this->app->make(AuthService::class);

    $result = $service->providerLogin([
        'email' => 'provider@example.test',
        'name' => 'Provider User',
        'provider' => 'google',
        'provider_id' => 'gp-1',
    ]);

    $this->assertInstanceOf(UserResource::class, $result);
    $user = User::where('email', 'provider@example.test')->firstOrFail();
    $this->assertTrue($user->hasRole('User'));
    $this->assertNotEmpty($user->api_token);

    $updated = $service->providerLogin([
        'email' => 'provider@example.test',
        'name' => 'Provider Renamed',
        'provider' => 'facebook',
        'provider_id' => 'fb-2',
    ]);

    $this->assertInstanceOf(UserResource::class, $updated);
    $user->refresh();
    $this->assertSame('Provider Renamed', $user->name);
    $this->assertSame('facebook', $user->provider);
    $this->assertSame('fb-2', $user->provider_id);
});

test('update user normalizes profile fields', function () {
    $user = $this->makeUser([], 'User');
    $location = $this->makeLocation();
    $service = $this->app->make(UserService::class);

    $result = $service->updateUser([
        'title' => 'mr',
        'name' => 'john doe',
        'phone' => '9801112222',
        'address' => 'lalitpur',
        'province_id' => $location['province']->id,
        'district_id' => $location['district']->id,
        'municipality_id' => $location['municipal']->id,
        'personal_info' => 'Some bio',
        'mobile' => '9803334444',
    ], $user);

    $this->assertInstanceOf(UserResource::class, $result);
    $user->refresh();
    $this->assertSame('Mr', $user->title);
    $this->assertSame('John Doe', $user->name);
    $this->assertSame('Lalitpur', $user->address);
    $this->assertSame('9801112222', $user->phone);
    $this->assertSame('9803334444', $user->mobile);
    $this->assertSame('Some bio', $user->personal_info);
    $this->assertSame($location['province']->id, (int) $user->province_id);
    $this->assertSame($location['district']->id, (int) $user->district_id);
    $this->assertSame($location['municipal']->id, (int) $user->municipality_id);
});

test('update social links normalizes urls and rejects invalid', function () {
    $user = $this->makeUser([], 'User');
    $service = $this->app->make(UserService::class);

    $valid = $service->updateSocialLinks([
        'facebook' => 'facebook.com/example',
        'twitter' => 'https://twitter.com/example',
        'linkedin' => 'linkedin.com/in/example',
        'instagram' => 'instagram.com/example',
    ], $user);

    $this->assertInstanceOf(UserResource::class, $valid);
    $user->refresh();
    $this->assertSame('http://facebook.com/example', $user->facebook);
    $this->assertSame('https://twitter.com/example', $user->twitter);
    $this->assertSame('http://linkedin.com/in/example', $user->linkedin);
    $this->assertSame('http://instagram.com/example', $user->instagram);

    $invalid = $service->updateSocialLinks([
        'facebook' => 'not a url',
        'twitter' => 'https://twitter.com/example',
        'linkedin' => 'https://linkedin.com/in/example',
        'instagram' => 'https://instagram.com/example',
    ], $user);

    $this->assertTrue((bool) $invalid->getData(true)['error']);
    $this->assertSame(404, $invalid->getData(true)['code']);
    $this->assertSame('http://facebook.com/example', $user->fresh()->facebook);
});

test('change password and update contact', function () {
    $user = $this->makeUser([], 'User');
    $service = $this->app->make(UserService::class);

    $wrong = $service->changePassword('wrong-old', 'newpassword', $user);
    $this->assertTrue((bool) $wrong->getData(true)['error']);
    $this->assertSame(403, $wrong->getData(true)['code']);

    $changed = $service->changePassword('password123', 'newpassword', $user);
    $this->assertFalse((bool) $changed->getData(true)['error']);
    $this->assertTrue(Hash::check('newpassword', $user->fresh()->password));

    $result = $service->updateContact('9809999999', $user);
    $this->assertInstanceOf(UserResource::class, $result);
    $this->assertSame('9809999999', $user->fresh()->phone);
});

test('request to be manager and assign manager', function () {
    $admin = $this->makeUser([], 'Super Admin');
    $user = $this->makeUser([], 'User');
    $service = $this->app->make(UserService::class);

    $this->assertTrue($service->requestToBeManager($user));
    $this->assertSame('pending', $user->fresh()->manager_status);
    Notification::assertSentTo($admin, RequestToBeManager::class);

    $assigned = $service->assignManager($user);
    $this->assertTrue($assigned['ok']);
    $this->assertTrue($user->fresh()->hasRole('Manager'));
    $this->assertSame('yes', $user->fresh()->manager_status);
    $this->assertFalse($service->assignManager($user)['ok']);

    $other = $this->makeUser([], 'User');
    $result = $service->assignManager($other);
    $this->assertTrue($result['ok']);
    $this->assertTrue($other->fresh()->hasRole('Manager'));
    $this->assertSame('yes', $other->fresh()->manager_status);
    $this->assertFalse($service->assignManager($other)['ok']);
});

test('favourites and property collections for owner and manager', function () {
    $owner = $this->makeUser([], 'User');
    $manager = $this->makeUser([], 'Manager');
    $user = $this->makeUser([], 'User');

    $property = $this->makeProperty([], $owner, [
        'manager_id' => $manager->id,
        'isApprovedManager' => true,
    ]);
    $unmanaged = $this->makeProperty([], $owner);

    $service = $this->app->make(UserService::class);

    $this->assertTrue($service->toggleFavouriteWeb($property, $user));
    $this->assertTrue($user->favProperties()->wherePivot('property_id', $property->id)->exists());
    $this->assertFalse($service->toggleFavouriteWeb($property, $user));
    $this->assertFalse($user->favProperties()->wherePivot('property_id', $property->id)->exists());
    $this->assertFalse($service->removeFavouriteWeb($property, $user));
    $this->assertTrue($service->toggleFavouriteWeb($property, $user));
    $this->assertTrue($service->removeFavouriteWeb($property, $user));

    $favResponse = $service->toggleFavourite($property->id, $user);
    $this->assertFalse((bool) $favResponse->getData(true)['error']);
    $this->assertTrue((bool) $favResponse->getData(true)['is_liked']);

    $owned = $service->getUserProperties($owner);
    $this->assertInstanceOf(MinimalPropertyCollection::class, $owned);
    $this->assertCount(2, $owned->response()->getData(true)['data']);

    $withoutManager = $service->getPropertiesWithoutManager($owner);
    $this->assertCount(1, $withoutManager->response()->getData(true)['data']);
    $this->assertSame($unmanaged->id, $withoutManager->response()->getData(true)['data'][0]['id']);

    $withManager = $service->listManagersWithProperties($owner);
    $this->assertInstanceOf(ManagerCollection::class, $withManager);
    $this->assertCount(1, $withManager->response()->getData(true)['data']);

    $notManager = $service->managedProperties($user);
    $this->assertTrue((bool) $notManager->getData(true)['error']);

    $managed = $service->managedProperties($manager);
    $this->assertInstanceOf(MinimalPropertyCollection::class, $managed);
    $this->assertCount(1, $managed->response()->getData(true)['data']);
    $this->assertSame($property->id, $managed->response()->getData(true)['data'][0]['id']);

    $paginatedManaged = $service->managedPropertiesPaginated($manager, 10);
    $this->assertSame(1, $paginatedManaged->total());

    $favourites = $service->favouritePropertiesPaginated($user, 10);
    $this->assertSame(1, $favourites->total());
});

test('admin create and update user use role names', function () {
    $managerRole = Role::findByName('Manager', 'web');
    $superAdminRole = Role::findByName('Super Admin', 'web');
    $service = $this->app->make(UserService::class);

    $manager = $service->adminCreateUser([
        'name' => 'Managed Person',
        'email' => 'managed@example.test',
        'password' => 'password123',
        'role' => $managerRole->id,
    ]);

    $this->assertTrue($manager->hasRole('Manager'));
    $this->assertSame('yes', $manager->manager_status);

    $user = $service->adminCreateUser([
        'name' => 'Plain Person',
        'email' => 'plain@example.test',
        'password' => 'password123',
        'role' => Role::findByName('User', 'web')->id,
    ]);

    $this->assertTrue($user->hasRole('User'));
    $this->assertSame('no', $user->fresh()->manager_status);

    $wrongPassword = $service->adminUpdateUser($user, [
        'name' => 'Plain Person',
        'email' => 'plain@example.test',
        'current_password' => 'wrong',
        'password' => 'newpassword',
        'password_confirmation' => 'newpassword',
    ]);
    $this->assertFalse($wrongPassword['ok']);

    $updated = $service->adminUpdateUser($user, [
        'name' => 'Promoted Person',
        'email' => 'plain@example.test',
        'role' => $superAdminRole->id,
        'current_password' => 'password123',
        'password' => 'newpassword',
        'password_confirmation' => 'newpassword',
    ]);

    $this->assertTrue($updated['ok']);
    $user->refresh();
    $this->assertSame('Promoted Person', $user->name);
    $this->assertTrue($user->hasRole('Super Admin'));
    $this->assertFalse($user->hasRole('User'));
    $this->assertSame('no', $user->manager_status);
    $this->assertTrue(Hash::check('newpassword', $user->password));
});

test('frontend profile and social links updates', function () {
    $user = $this->makeUser([], 'User');
    $service = $this->app->make(UserService::class);

    $service->updateFrontendProfile([
        'title' => 'ms',
        'name' => 'sita devi',
        'phone' => '9802223333',
        'address' => 'bhaktapur',
        'personal_info' => 'Frontend bio',
    ], $user);

    $this->assertSame('Ms', $user->fresh()->title);
    $this->assertSame('Sita Devi', $user->fresh()->name);
    $this->assertSame('Bhaktapur', $user->fresh()->address);
    $this->assertTrue($service->verifyCurrentPassword($user, 'password123'));

    $service->setPassword($user, 'changed123');
    $this->assertTrue(Hash::check('changed123', $user->fresh()->password));

    $service->updateFrontendSocialLinks([
        'facebook' => 'https://facebook.com/one',
        'twitter' => 'https://twitter.com/two',
        'linkedin' => null,
        'instagram' => null,
    ], $user);

    $user->refresh();
    $this->assertSame('https://facebook.com/one', $user->facebook);
    $this->assertSame('https://twitter.com/two', $user->twitter);
    $this->assertNull($user->linkedin);
    $this->assertNull($user->instagram);
});
