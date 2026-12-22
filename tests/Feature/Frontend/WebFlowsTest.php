<?php

use App\Models\ContactMessage;
use App\Models\Subscriber;
use App\Models\User;
use Database\Seeders\SiteSettingSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    $this->seedRoles();
    $this->seed(SiteSettingSeeder::class);
    Mail::fake();
    Notification::fake();
});

test('web login only authenticates active users and logout clears the session', function () {
    $active = $this->makeUser(['email' => 'web-active@example.test'], 'User');
    $inactive = $this->makeUser(['email' => 'web-inactive@example.test', 'status' => 0], 'User');

    $this->from('/login')
        ->post(route('fe.login'), [
            'email' => $active->email,
            'password' => 'wrong-password',
        ])
        ->assertRedirect('/login')
        ->assertSessionHasErrors('email');

    $this->from('/login')
        ->post(route('fe.login'), [
            'email' => $inactive->email,
            'password' => 'password123',
        ])
        ->assertRedirect('/login')
        ->assertSessionHasErrors('email');
    $this->assertGuest();

    $this->post(route('fe.login'), [
        'email' => $active->email,
        'password' => 'password123',
    ])->assertRedirect(route('fe.home'));
    $this->assertAuthenticatedAs($active);

    $this->post(route('fe.logout'))
        ->assertRedirect(route('fe.getLoginForm'));
    $this->assertGuest();
});

test('web login validation redirects back with errors and old input', function () {
    $this->from('/login')
        ->post(route('fe.login'), [
            'email' => 'keep@example.test',
        ])
        ->assertRedirect('/login')
        ->assertSessionHasErrors('password')
        ->assertSessionHasInput('email', 'keep@example.test');
});

test('guest web registration and confirmation follow the legacy flash flow', function () {
    $location = $this->makeLocation();

    $invalid = $this->from('/register')->post(route('fe.registerUser'), [
        'name' => 'New Person',
        'email' => 'new-person@example.test',
        'password' => 'secret123',
        'password_confirmation' => 'different',
    ]);

    $invalid->assertRedirect('/register');
    $invalid->assertSessionHasErrors(['phone', 'province', 'district', 'municipal', 'address']);
    $this->assertGuest();

    $valid = $this->from('/register')->post(route('fe.registerUser'), [
        'name' => 'new person',
        'email' => 'new-person@example.test',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
        'phone' => '9800000021',
        'province' => $location['province']->id,
        'district' => $location['district']->id,
        'municipal' => $location['municipal']->id,
        'address' => 'lakeside',
    ]);

    $valid->assertRedirect(route('fe.getLoginForm'));
    $valid->assertSessionHas('success');

    $user = User::where('email', 'new-person@example.test')->firstOrFail();
    expect($user->name)->toBe('New Person');
    expect((bool) $user->status)->toBeFalse();
    expect($user->hasRole('User'))->toBeTrue();

    $this->get(route('fe.confirmRegister', [$user->id, $user->token]))
        ->assertRedirect(route('fe.getLoginForm'));
    $user->refresh();
    expect((bool) $user->status)->toBeTrue();
    expect($user->token)->toBeNull();
});

test('contact form preserves redirects, validation and success flash', function () {
    $this->from(route('fe.contact'))
        ->post(route('fe.contact.store'), ['email' => 'invalid-email'])
        ->assertRedirect(route('fe.contact'))
        ->assertSessionHasErrors(['name', 'email', 'subject', 'phone', 'message'])
        ->assertSessionHasInput('email', 'invalid-email');

    $this->from(route('fe.contact'))
        ->post(route('fe.contact.store'), [
            'name' => 'Web Visitor',
            'email' => 'web-visitor@example.test',
            'subject' => 'Question',
            'phone' => '9800000022',
            'message' => 'Please share details',
        ])
        ->assertRedirect(route('fe.contact'))
        ->assertSessionHas('success', 'Your Message Has Been Delivered.');

    expect(ContactMessage::where('email', 'web-visitor@example.test')->exists())->toBeTrue();
});

test('subscriber form flashes legacy keys and confirmation activates the subscriber', function () {
    $this->from('/')
        ->post(route('fe.storeSubscriber'), ['email' => 'invalid-email'])
        ->assertRedirect('/')
        ->assertSessionHasErrors('email');

    $this->from('/')
        ->post(route('fe.storeSubscriber'), ['email' => 'reader@example.test'])
        ->assertRedirect('/')
        ->assertSessionHas('success', 'Please check your email to confirm subscription, Thank You!')
        ->assertSessionHas('subscribe', 'subscribe');

    $subscriber = Subscriber::where('email', 'reader@example.test')->firstOrFail();
    expect($subscriber->token)->not->toBeNull();
    expect((bool) $subscriber->status)->toBeFalse();

    $this->from('/')
        ->get(route('fe.confirmSubscription', $subscriber->token))
        ->assertRedirect('/')
        ->assertSessionHas('success', 'Thank you! For Subscribing.');

    $subscriber->refresh();
    expect((bool) $subscriber->status)->toBeTrue();
    expect($subscriber->token)->toBeNull();
});

test('legacy validation flash context is preserved for frontend forms', function () {
    $owner = $this->makeUser([], 'User');
    $property = $this->makeProperty([], $owner);

    $this->actingAs($owner)
        ->from(route('user.property.edit', $property->slug))
        ->post(route('users.property.info.store', $property->id), [
            'owner_name' => 'Sticky Owner',
        ])
        ->assertRedirect(route('user.property.edit', $property->slug))
        ->assertSessionHasErrors(['owner_address', 'owner_contact'])
        ->assertSessionHasInput('owner_name', 'Sticky Owner')
        ->assertSessionHas('tabName', 'more-info-id');

    $this->actingAs($owner)
        ->from(route('fe.singleProperty', $property->slug))
        ->post(route('fe.store.property.review', $property->id), ['rating' => 5])
        ->assertRedirect(route('fe.singleProperty', $property->slug))
        ->assertSessionHasErrors('client_message')
        ->assertSessionHas('review', 'review');

    $this->actingAs($owner)
        ->from(route('user.profile'))
        ->post(route('user.updateContact'), ['phone' => ''])
        ->assertRedirect(route('user.profile'))
        ->assertSessionHasErrors('phone')
        ->assertSessionHas('phone', 'phone');

    $this->actingAs($owner)
        ->from(route('user.property.create'))
        ->post(route('user.property.store'), [
            'additional_features' => ['Solar', '', 'Water'],
        ])
        ->assertRedirect(route('user.property.create'))
        ->assertSessionHasErrors(['title', 'featured_image'])
        ->assertSessionHas('tabName', 'general-id')
        ->assertSessionHas('oldFields', [0 => 'Solar', 2 => 'Water']);

    $this->actingAs($owner)
        ->from(route('user.property.manager.index'))
        ->post(route('user.property.manager.request'), [])
        ->assertRedirect(route('user.property.manager.index'))
        ->assertSessionHasErrors(['property', 'manager'])
        ->assertSessionHas('tabName', 'manager_nav');
});

test('guest protected frontend routes redirect to the login form', function () {
    $this->get(route('user.profile'))
        ->assertRedirect(route('fe.login'));
});

test('recent properties sidebars and footer expose verified listings, policy links and social links', function () {
    DB::table('site_settings')->update([
        'site_logo' => 'incognito-logo.png',
        'site_favicon' => 'incognito-favicon.png',
        'facebook' => 'https://facebook.com/incognito',
        'twitter' => 'https://twitter.com/incognito',
        'linkedin' => 'https://linkedin.com/company/incognito',
        'instagram' => 'https://instagram.com/incognito',
    ]);

    $oldest = $this->makeProperty(['title' => 'Oldest Verified Home']);
    $middle = $this->makeProperty(['title' => 'Middle Verified Home']);
    $newest = $this->makeProperty(['title' => 'Newest Verified Home']);
    $pending = $this->makeProperty(['title' => 'Pending Latest Home', 'verify_status' => 'pending']);
    $unverified = $this->makeProperty(['title' => 'Unverified Latest Home', 'verify_status' => 'unverified']);
    $inactive = $this->makeProperty(['title' => 'Inactive Latest Home', 'status' => 0]);

    DB::table('properties')->where('id', $oldest->id)->update(['created_at' => now()->subDays(3)]);
    DB::table('properties')->where('id', $middle->id)->update(['created_at' => now()->subDays(2)]);
    DB::table('properties')->where('id', $newest->id)->update(['created_at' => now()->subDay()]);
    DB::table('properties')->whereIn('id', [$pending->id, $unverified->id, $inactive->id])->update(['created_at' => now()]);

    foreach ([route('fe.faq'), route('fe.blogs')] as $url) {
        $response = $this->get($url)->assertOk();

        $response->assertSeeInOrder(['Newest Verified Home', 'Middle Verified Home', 'Oldest Verified Home'])
            ->assertDontSee('Pending Latest Home')
            ->assertDontSee('Unverified Latest Home')
            ->assertDontSee('Inactive Latest Home')
            ->assertSee('Rs. 100,000')
            ->assertSee(route('fe.faq'))
            ->assertSee(route('fe.conditions'))
            ->assertSee(route('fe.policy'))
            ->assertSee('https://facebook.com/incognito')
            ->assertSee('https://twitter.com/incognito')
            ->assertSee('https://linkedin.com/company/incognito')
            ->assertSee('https://instagram.com/incognito')
            ->assertSee('incognito-logo.png')
            ->assertSee('incognito-favicon.png');
    }
});
