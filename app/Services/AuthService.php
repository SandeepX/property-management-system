<?php

namespace App\Services;

use App\CustomServices\ImageService;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class AuthService
{
    public function __construct(protected NotificationService $notifications) {}

    /**
     * Log a user in through the API (email or phone + password).
     */
    public function login(array $data)
    {
        $email = $data['email'] ?? null;
        $phone = $data['phone'] ?? null;
        $password = $data['password'] ?? null;

        if (! empty($email)) {
            $credentials = ['email' => $email, 'password' => $password];
        } elseif (! empty($phone)) {
            $credentials = ['phone' => $phone, 'password' => $password];
        } else {
            return sendResponse('Please try logging in with valid credentials.', true, 404);
        }

        if (! auth()->attempt($credentials)) {
            return sendResponse('Your credentials do not match. Please try again with valid credentials.', true, 404);
        }

        $user = auth()->user();

        if (! $user->status) {
            return sendResponse('Please verify your email address.', true);
        }

        $user->api_token = $this->generateApiToken();

        if (! empty($data['device_token'])) {
            $user->device_token = $data['device_token'];
        }

        $user->save();

        return new UserResource($user);
    }

    /**
     * Register a new user from the API.
     */
    public function registerUser(array $data)
    {
        if (! empty($data['email']) && User::where('email', $data['email'])->exists()) {
            return sendResponse('Email already exists. Please log in.', true, 422);
        }

        $user = new User;
        $user->name = ucwords(strtolower((string) ($data['name'] ?? '')));
        $user->email = strtolower((string) $data['email']);
        $user->password = Hash::make($data['password']);
        $user->province_id = $data['province_id'];
        $user->district_id = $data['district_id'];
        $user->municipality_id = $data['municipality_id'];
        $user->address = ucwords(strtolower((string) $data['address']));
        $user->phone = $data['phone'];
        $user->token = Str::random(40);
        $user->status = false;
        $user->save();

        $this->assignRole($user, 'User');

        $this->notifications->sendRegistrationConfirmation($user);

        return sendResponse('A Verification Email Has Been Sent To Your E-Mail Address. Please Verify To Login.');
    }

    /**
     * Social / provider login through the API.
     */
    public function providerLogin(array $data)
    {
        $user = null;

        if (! empty($data['email'])) {
            $user = User::where('email', $data['email'])->first();
        } elseif (! empty($data['phone'])) {
            $user = User::where('phone', $data['phone'])->first();
        } else {
            return sendResponse('Email or phone field is required.', true, 404);
        }

        if ($user) {
            if (! empty($data['name'])) {
                $user->name = $data['name'];
            }
            $user->provider = $data['provider'];
            $user->provider_id = $data['provider_id'];
            $user->api_token = $this->generateApiToken();

            if (! empty($data['device_token'])) {
                $user->device_token = $data['device_token'];
            }

            $user->save();

            return new UserResource($user);
        }

        $user = new User;

        if (! empty($data['image'])) {
            $user->user_image = $this->storeRemoteImage($data['image']);
        }

        if (! empty($data['name'])) {
            $user->name = $data['name'];
        }

        $user->email = $data['email'] ?? null;
        $user->provider = $data['provider'];
        $user->provider_id = $data['provider_id'];

        if (! empty($data['phone'])) {
            $user->phone = $data['phone'];
        }

        if (! empty($data['address'])) {
            $user->address = $data['address'];
        }

        $user->api_token = $this->generateApiToken();

        if (! empty($data['device_token'])) {
            $user->device_token = $data['device_token'];
        }

        $user->save();

        $this->assignRole($user, 'User');

        return new UserResource($user);
    }

    /**
     * Create a user for the legacy admin registration endpoint.
     */
    public function registerAdminUser(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }

    /**
     * Attempt a stateful web login for active users.
     */
    public function attemptWebLogin(array $data, bool $remember = false): bool
    {
        return Auth::attempt([
            'email' => $data['email'],
            'password' => $data['password'],
            'status' => 1,
        ], $remember);
    }

    public function logoutWeb(): void
    {
        Auth::logout();
    }

    public function logout()
    {
        $user = auth()->user();

        if ($user) {
            $user->api_token = null;
            $user->save();
        }

        auth()->forgetGuards();

        return sendResponse('Logged out successfully', false, 200);
    }

    /**
     * Register a user through the public web form.
     */
    public function registerFrontend(array $data): User
    {
        $user = new User;
        $user->name = ucwords(strtolower($data['name']));
        $user->email = strtolower($data['email']);
        $user->password = Hash::make($data['password']);
        $user->province_id = $data['province'] ?? $data['province_id'] ?? null;
        $user->district_id = $data['district'] ?? $data['district_id'] ?? null;
        $user->municipality_id = $data['municipality_id'] ?? $data['municipal'] ?? $data['municipality'] ?? null;
        $user->address = ucwords(strtolower($data['address']));
        $user->phone = $data['phone'];
        $user->token = Str::random(40);
        $user->status = false;
        $user->save();

        $this->assignRole($user, 'User');

        $this->notifications->sendRegistrationConfirmation($user);

        return $user;
    }

    public function confirmRegistration($userId, $token): User
    {
        $user = User::where('id', $userId)->where('token', $token)->firstOrFail();

        $user->verify();
        $user->save();

        $this->notifications->sendWelcomeEmail($user);
        $this->notifications->notifyAdminsOfNewUser($user);

        return $user;
    }

    /**
     * Find or create a user from a Socialite user payload.
     */
    public function findOrCreateSocialUser($getInfo, string $provider): User
    {
        $provider = strtolower($provider);

        $user = ! empty($getInfo->email)
            ? User::where('email', $getInfo->email)->first()
            : User::where('provider_id', $getInfo->id)->first();

        if (! $user) {
            $user = new User;
            $user->name = $getInfo->name;
            $user->email = $getInfo->email;
            $user->provider = $provider;
            $user->provider_id = $getInfo->id;
            $user->status = true;

            if (! empty($getInfo->avatar)) {
                $user->provider_image = $this->storeRemoteImage($getInfo->avatar);
            }

            $user->save();
            $this->assignRole($user, 'User');

            return $user;
        }

        $user->provider = $provider;
        $user->provider_id = $getInfo->id;
        $user->status = true;

        if (! empty($getInfo->avatar)) {
            $oldFileName = $user->provider_image;
            $user->provider_image = $this->storeRemoteImage($getInfo->avatar);

            if (! empty($oldFileName) && $oldFileName !== $user->provider_image) {
                ImageService::deleteImage($oldFileName);
            }
        }

        $user->save();
        $this->assignRole($user, 'User');

        return $user;
    }

    public function generateApiToken(): string
    {
        do {
            $apiToken = Str::random(60);
        } while (User::where('api_token', $apiToken)->exists());

        return $apiToken;
    }

    protected function assignRole(User $user, string $roleName): void
    {
        $role = Role::findOrCreate($roleName, 'web');

        if (! $user->hasRole($roleName)) {
            $user->assignRole($role);
        }
    }

    protected function storeRemoteImage(string $url): string
    {
        $imageName = 'social'.time().'.jpg';
        $directory = public_path('common/images');

        File::ensureDirectoryExists($directory);
        File::put($directory.'/'.$imageName, file_get_contents($url));

        return $imageName;
    }
}
