<?php

namespace Tests\Feature\Api;

use App\Models\Property;
use App\Models\PropertyAddress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\Concerns\CreatesDomainData;
use Tests\TestCase;

class ApiV1Test extends TestCase
{
    use CreatesDomainData;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedRoles();
        Mail::fake();
        Notification::fake();
    }

    public function test_api_validation_failures_keep_legacy_http_200_envelope(): void
    {
        $response = $this->postJson('/api/login', []);

        $response->assertOk();
        $response->assertJson([
            'error' => true,
            'code' => 404,
        ]);
        $response->assertJsonValidationErrors(['password'], 'errors');
        $this->assertSame(
            collect($response->json('errors'))->flatten()->first(),
            $response->json('message')
        );

        $contact = $this->postJson('/api/contactus', ['email' => 'not-an-email']);

        $contact->assertOk();
        $contact->assertJson([
            'error' => true,
            'code' => 404,
        ]);
        $contact->assertJsonValidationErrors(['name', 'email'], 'errors');
    }

    public function test_api_login_grants_a_token_and_protects_user_routes(): void
    {
        $user = $this->makeUser([
            'email' => 'api-user@example.test',
        ], 'User');

        $login = $this->postJson('/api/login', [
            'email' => 'api-user@example.test',
            'password' => 'password123',
            'device_token' => 'device-abc',
        ]);

        $login->assertOk();
        $login->assertJson([
            'error' => false,
            'code' => 200,
            'data' => [
                'id' => $user->id,
                'email' => 'api-user@example.test',
            ],
        ]);

        $token = $login->json('data.api_token');
        $this->assertNotEmpty($token);
        $this->assertSame($token, $user->fresh()->api_token);
        $this->assertSame('device-abc', $user->fresh()->device_token);

        $this->getJson('/api/user')->assertUnauthorized();

        $this->withToken($token)
            ->getJson('/api/user')
            ->assertOk()
            ->assertJson([
                'error' => false,
                'code' => 200,
                'data' => [
                    'id' => $user->id,
                ],
            ]);

        $this->withToken($token)
            ->getJson('/api/logout')
            ->assertOk()
            ->assertJson([
                'error' => false,
                'code' => 200,
            ]);

        $this->assertNull($user->fresh()->api_token);

        $this->withToken($token)
            ->getJson('/api/user')
            ->assertUnauthorized();
    }

    public function test_api_login_and_provider_failures_preserve_messages(): void
    {
        $inactive = $this->makeUser([
            'email' => 'inactive-api@example.test',
            'status' => 0,
        ], 'User');

        $wrongPassword = $this->postJson('/api/login', [
            'email' => 'inactive-api@example.test',
            'password' => 'wrong-password',
        ]);
        $wrongPassword->assertOk();
        $this->assertTrue($wrongPassword->json('error'));
        $this->assertSame(404, $wrongPassword->json('code'));

        $inactiveLogin = $this->postJson('/api/login', [
            'email' => 'inactive-api@example.test',
            'password' => 'password123',
        ]);
        $inactiveLogin->assertOk();
        $inactiveLogin->assertJson([
            'error' => true,
            'message' => 'Please verify your email address.',
        ]);

        $provider = $this->postJson('/api/provider', [
            'name' => 'Provider New',
            'email' => 'provider-api@example.test',
            'provider' => 'google',
            'provider_id' => 'google-001',
        ]);

        $provider->assertOk();
        $provider->assertJson([
            'error' => false,
            'code' => 200,
            'data' => [
                'name' => 'Provider New',
                'email' => 'provider-api@example.test',
            ],
        ]);

        $created = User::where('email', 'provider-api@example.test')->firstOrFail();
        $this->assertTrue($created->hasRole('User'));
        $this->assertNotEmpty($created->api_token);

        $byPhone = $this->postJson('/api/provider', [
            'name' => 'Phone Provider',
            'phone' => '9800000099',
            'provider' => 'facebook',
            'provider_id' => 'fb-001',
        ]);

        $byPhone->assertOk();
        $byPhone->assertJson(['error' => false, 'code' => 200]);
        $this->assertDatabaseHas('users', [
            'phone' => '9800000099',
            'provider' => 'facebook',
            'provider_id' => 'fb-001',
        ]);
    }

    public function test_api_registration_uses_validation_and_creates_inactive_user(): void
    {
        $location = $this->makeLocation();
        $existing = $this->makeUser(['email' => 'taken@example.test'], 'User');

        $duplicate = $this->postJson('/api/register', [
            'name' => 'Taken User',
            'email' => $existing->email,
            'password' => 'secret123',
            'province_id' => $location['province']->id,
            'district_id' => $location['district']->id,
            'municipality_id' => $location['municipal']->id,
            'address' => 'somewhere',
            'phone' => '9800000011',
        ]);

        $duplicate->assertOk();
        $duplicate->assertJsonValidationErrors(['email'], 'errors');

        $response = $this->postJson('/api/register', [
            'name' => 'new api person',
            'email' => 'NEW-API@example.test',
            'password' => 'secret123',
            'province_id' => $location['province']->id,
            'district_id' => $location['district']->id,
            'municipality_id' => $location['municipal']->id,
            'address' => 'lakeside',
            'phone' => '9800000012',
        ]);

        $response->assertOk();
        $response->assertJson([
            'error' => false,
            'code' => 200,
        ]);

        $user = User::where('email', 'new-api@example.test')->firstOrFail();
        $this->assertSame('New Api Person', $user->name);
        $this->assertFalse((bool) $user->status);
        $this->assertNotNull($user->token);
        $this->assertTrue($user->hasRole('User'));
    }

    public function test_api_property_listing_detail_and_filter_responses(): void
    {
        $owner = $this->makeUser([], 'User');
        $location = $this->makeLocation();

        $verified = $this->makeProperty([
            'title' => 'Api Listed Villa',
            'verify_status' => 'verified',
            'feature_status' => 'featured',
            'price' => 450000,
            'bedrooms' => 3,
            'bathrooms' => 2,
        ], $owner);

        $unverified = $this->makeProperty([
            'title' => 'Api Hidden Villa',
            'verify_status' => 'unverified',
        ], $owner);

        $address = new PropertyAddress;
        $address->property_id = $verified->id;
        $address->address = 'API Street';
        $address->latitude = '27.7';
        $address->longitude = '85.3';
        $address->province_id = $location['province']->id;
        $address->district_id = $location['district']->id;
        $address->municipality_id = $location['municipal']->id;
        $address->save();

        $this->getJson('/api/properties')
            ->assertOk()
            ->assertJson(['error' => false, 'code' => 200])
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $verified->id);

        $detail = $this->getJson('/api/property/'.$verified->id);
        $detail->assertOk();
        $detail->assertJson([
            'error' => false,
            'code' => 200,
        ]);
        $detail->assertJsonPath('data.property.title', 'Api Listed Villa');
        $this->assertSame(1, (int) $verified->fresh()->view_count);

        $missing = $this->getJson('/api/property/999999');
        $missing->assertOk();
        $missing->assertJson([
            'error' => true,
            'code' => 404,
            'message' => 'Property not found.',
        ]);

        $filtered = $this->postJson('/api/filter', [
            'status' => $verified->property_status_id,
            'type' => $verified->property_subcategory_id,
            'min_price' => 400000,
            'max_price' => 500000,
            'bedrooms' => 3,
            'bathrooms' => 2,
            'address' => $location['municipal']->id,
            'search_key' => 'Listed',
        ]);

        $filtered->assertOk();
        $filtered->assertJson([
            'error' => false,
            'code' => 200,
        ]);
        $filtered->assertJsonCount(1, 'data');
        $filtered->assertJsonPath('data.0.id', $verified->id);

        $excluded = $this->postJson('/api/filter', [
            'search_key' => 'Hidden',
        ]);
        $excluded->assertOk();
        $excluded->assertJsonCount(0, 'data');
        $this->assertNotEmpty($unverified->id);
    }

    public function test_api_property_write_routes_require_auth_and_validate(): void
    {
        $payload = [
            'title' => 'Invalid Property',
            'category_id' => 1,
            'sub_category_id' => 1,
            'property_status_id' => 1,
            'price' => 'not-an-integer',
        ];

        $this->postJson('/api/property', $payload)->assertUnauthorized();

        $owner = $this->makeUser([], 'User');
        $token = 'api-token-for-owner';
        $owner->api_token = $token;
        $owner->save();

        $store = $this->withToken($token)->postJson('/api/property', $payload);
        $store->assertOk();
        $store->assertJson([
            'error' => true,
            'code' => 404,
        ]);
        $store->assertJsonValidationErrors([
            'price',
            'area_size',
            'area_size_postfix',
            'featured_image',
            'address',
            'latitude',
            'longitude',
            'province_id',
            'district_id',
            'municipality_id',
        ], 'errors');

        $property = $this->makeProperty([], $owner);
        $update = $this->withToken($token)->putJson('/api/property', $payload);

        $update->assertOk();
        $update->assertJson([
            'error' => true,
            'code' => 404,
        ]);
        $update->assertJsonValidationErrors(['property_id'], 'errors');

        $updateMissing = $this->withToken($token)->putJson('/api/property', array_merge($payload, [
            'property_id' => 999999,
        ]));
        $updateMissing->assertOk();
        $updateMissing->assertJsonValidationErrors(['property_id'], 'errors');
        $this->assertNotNull(Property::find($property->id));
    }
}
