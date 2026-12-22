<?php

namespace App\Services;

use App\CustomServices\ImageService;
use App\Enums\UserManagerStatus;
use App\Http\Resources\Collection\ManagerCollection;
use App\Http\Resources\Collection\MinimalPropertyCollection;
use App\Http\Resources\Collection\UserNotificationCollections;
use App\Http\Resources\UserResource;
use App\Notifications\UserNotification;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserService
{
    public function __construct(
        protected NotificationService $notifications,
        protected PropertyVerificationService $verification,
        protected ManagerRequestService $managerRequests
    ) {}

    /* ---------------------------------------------------------------------
     | API profile operations
     | -------------------------------------------------------------------*/

    public function getUserDetails()
    {
        return new UserResource(auth()->user());
    }

    public function updateUser(array $data, User $user)
    {
        $user->title = ucwords(strtolower($data['title']));
        $user->name = ucwords(strtolower($data['name']));
        $user->phone = $data['phone'];
        $user->address = ucwords(strtolower($data['address']));
        $user->province_id = $data['province_id'] ?? null;
        $user->district_id = $data['district_id'] ?? null;
        $user->municipality_id = $data['municipality_id'] ?? null;
        $user->personal_info = $data['personal_info'] ?? null;
        $user->mobile = $data['mobile'] ?? null;

        if (! empty($data['user_image'])) {
            $this->deleteUserImageFile($user->user_image);
            $user->user_image = $this->storeBase64Image($data['user_image']);
        }

        $user->save();

        return new UserResource($user);
    }

    public function updateSocialLinks(array $data, User $user)
    {
        $networks = ['facebook', 'twitter', 'linkedin', 'instagram'];

        $normalized = [];
        foreach ($networks as $network) {
            $normalized[$network] = $this->normalizeUrl((string) ($data[$network] ?? ''));

            if (! filter_var($normalized[$network], FILTER_VALIDATE_URL)) {
                return sendResponse("Please enter a valid url for {$network}.", true, 404);
            }
        }

        foreach ($networks as $network) {
            $user->{$network} = $normalized[$network];
        }

        $user->save();

        return new UserResource($user);
    }

    public function changePassword(string $oldPassword, string $newPassword, User $user)
    {
        if (! Hash::check($oldPassword, $user->password)) {
            return sendResponse('Your old password does not match', true, 403);
        }

        $user->password = Hash::make($newPassword);
        $user->save();

        return sendResponse('Password has been changed successfully.');
    }

    public function updateContact(string $phone, User $user)
    {
        $user->phone = $phone;
        $user->save();

        return new UserResource($user);
    }

    public function sendRequest(User $user)
    {
        if (! $this->requestToBeManager($user)) {
            return sendResponse('You already are a manager.', true, 200);
        }

        return sendResponse('Manager Request Has Been Sent.', false, 200);
    }

    /**
     * @return bool False when the user is already a manager.
     */
    public function requestToBeManager(User $user): bool
    {
        if ($user->hasRole('Manager')) {
            return false;
        }

        $user->manager_status = UserManagerStatus::Pending->value;
        $user->save();

        $this->notifications->notifyAdminsOfRequestToBeManager($user);

        return true;
    }

    public function getUserProperties(User $user)
    {
        $properties = Property::whereHas('information', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->latest()->get();

        return new MinimalPropertyCollection($properties);
    }

    public function listManagersWithProperties(User $user)
    {
        $properties = Property::with('information')
            ->ownedBy($user->id)
            ->hasManager()
            ->latest()
            ->get();

        return new ManagerCollection($properties);
    }

    public function getPropertiesWithoutManager(User $user)
    {
        $properties = Property::with('information')
            ->ownedBy($user->id)
            ->withoutManager()
            ->latest()
            ->get();

        return new MinimalPropertyCollection($properties);
    }

    public function managedProperties(User $user)
    {
        if (! $user->hasRole('Manager')) {
            return sendResponse('You are not a manager.', true, 200);
        }

        $properties = Property::managedBy($user->id, true)->latest()->get();

        return new MinimalPropertyCollection($properties);
    }

    public function favouritePropertiesPaginated(User $user, int $perPage = 10)
    {
        return $user->favProperties()->paginate($perPage);
    }

    public function managedPropertiesPaginated(User $user, int $perPage = 10)
    {
        return Property::managedBy($user->id, true)->verified()->latest()->paginate($perPage);
    }

    public function getAllFavProperties(User $user)
    {
        $properties = $user->favProperties()->get();

        return new MinimalPropertyCollection($properties);
    }

    public function toggleFavourite($propertyId, User $user)
    {
        $property = Property::findOrFail($propertyId);
        $liked = ! $this->toggleFavouriteWeb($property, $user);

        return sendResponse(
            $property->title.($liked ? ' property removed from your favourite.' : ' property added to your favourite.'),
            false,
            200,
            ['is_liked' => ! $liked]
        );
    }

    /**
     * @return bool True when the property is now favourited, false when removed.
     */
    public function toggleFavouriteWeb(Property $property, User $user): bool
    {
        $alreadyFav = $user->favProperties()->wherePivot('property_id', $property->id)->exists();

        if ($alreadyFav) {
            $this->removeFavouriteWeb($property, $user);

            return false;
        }

        $user->favProperties()->attach($property->id);
        $this->notifyPropertyLiked($property, $user);

        return true;
    }

    public function removeFavouriteWeb(Property $property, User $user): bool
    {
        $exists = $user->favProperties()->wherePivot('property_id', $property->id)->exists();

        if ($exists) {
            $user->favProperties()->detach($property->id);
        }

        return $exists;
    }

    protected function notifyPropertyLiked(Property $property, User $user): void
    {
        $propertyUser = $property->information?->user;

        if (! $propertyUser || ! $propertyUser->exists) {
            return;
        }

        $route = route('fe.singleProperty', $property->slug);
        $image = $user->user_image ?: $user->provider_image;
        $msg = $user->name.' has liked your property '.$property->title.'.';

        $androidMessage = [
            'message' => $msg,
            'user_id' => $user->id,
            'user_image' => photoToUrl($image, '/common/images/'),
            'property_id' => $property->id,
            'property_slug' => $property->slug,
            'notification_type' => 'LikeProperty',
        ];

        $this->notifications->sendUserNotification($msg, $route, $image, $propertyUser, $androidMessage);
        $this->notifications->pushAndroid($propertyUser, $msg, $androidMessage);
    }

    public function getNotifications(User $user)
    {
        $user->unreadNotifications()
            ->where('type', '=', UserNotification::class)
            ->get()
            ->markAsRead();

        return new UserNotificationCollections($user->notifications);
    }

    public function requestVerificationFromProperty($propertyId, User $user)
    {
        $property = Property::findOrFail($propertyId);
        $result = $this->verification->requestVerification($property, $user);

        return sendResponse($result['message'], ! $result['ok'], 200);
    }

    public function requestFeaturingFromProperty($propertyId, User $user)
    {
        $property = Property::findOrFail($propertyId);
        $result = $this->verification->requestFeaturing($property, $user);

        return sendResponse($result['message'], ! $result['ok'], 200);
    }

    /* ---------------------------------------------------------------------
     | Manager request API operations (delegated)
     | -------------------------------------------------------------------*/

    public function requestManager(array $data, User $user)
    {
        $result = $this->managerRequests->requestManagerForOwner($data, $user);

        return sendResponse($result['message'], ! $result['ok'], 200);
    }

    public function editManager(array $data, User $user)
    {
        $result = $this->managerRequests->editManagerForOwner($data, $user);

        return sendResponse($result['message'], ! $result['ok'], 200);
    }

    public function deleteManager($propertyId, User $user)
    {
        $result = $this->managerRequests->deleteManagerForOwner($propertyId, $user);

        return sendResponse($result['message'], ! $result['ok'], 200);
    }

    /* ---------------------------------------------------------------------
     | Frontend profile operations
     | -------------------------------------------------------------------*/

    public function updateFrontendProfile(array $data, User $user, ?UploadedFile $image = null): void
    {
        $user->title = ucwords(strtolower($data['title']));
        $user->name = ucwords(strtolower($data['name']));
        $user->phone = $data['phone'];
        $user->address = ucwords(strtolower($data['address']));
        $user->personal_info = $data['personal_info'] ?? $user->personal_info;

        if ($image) {
            $oldFileName = $user->user_image;
            $user->user_image = ImageService::saveImage($image);

            if (! empty($oldFileName) && $oldFileName !== $user->user_image) {
                ImageService::deleteImage($oldFileName);
            }
        }

        $user->save();
    }

    public function updateFrontendSocialLinks(array $data, User $user): void
    {
        foreach (['facebook', 'twitter', 'linkedin', 'instagram'] as $network) {
            $user->{$network} = $data[$network] ?? null;
        }

        $user->save();
    }

    public function verifyCurrentPassword(User $user, string $currentPassword): bool
    {
        return Hash::check($currentPassword, $user->password);
    }

    public function setPassword(User $user, string $newPassword): void
    {
        $user->password = Hash::make($newPassword);
        $user->save();
    }

    /* ---------------------------------------------------------------------
     | Admin user management
     | -------------------------------------------------------------------*/

    public function adminCreateUser(array $data, ?UploadedFile $image = null): User
    {
        $user = new User;
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = Hash::make($data['password']);
        $user->address = $data['address'] ?? null;
        $user->phone = $data['phone'] ?? null;
        $user->mobile = $data['mobile'] ?? null;

        if ($image) {
            $user->user_image = ImageService::saveImage($image);
        }

        $role = Role::findOrFail($data['role']);

        if ($role->name === 'Manager') {
            $user->manager_status = UserManagerStatus::Yes->value;
        }

        $user->save();
        $user->assignRole($role);

        return $user;
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function adminUpdateUser(User $user, array $data, ?UploadedFile $image = null): array
    {
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->address = $data['address'] ?? null;
        $user->phone = $data['phone'] ?? null;
        $user->mobile = $data['mobile'] ?? null;

        if ($image) {
            $oldFileName = $user->user_image;
            $user->user_image = ImageService::saveImage($image);

            if (! empty($oldFileName) && $oldFileName !== $user->user_image) {
                ImageService::deleteImage($oldFileName);
            }
        }

        if (! empty($data['current_password']) && ! empty($data['password'])) {
            if (! Hash::check($data['current_password'], $user->password)) {
                return ['ok' => false, 'message' => 'The Current Password did not match!'];
            }

            $user->password = Hash::make($data['password']);
        }

        if (! empty($data['role'])) {
            $role = Role::findOrFail($data['role']);
            $user->manager_status = $role->name === 'Manager'
                ? UserManagerStatus::Yes->value
                : UserManagerStatus::No->value;

            $user->save();
            $user->syncRoles($role);

            return ['ok' => true, 'message' => 'Profile Was Updated!'];
        }

        $user->save();

        return ['ok' => true, 'message' => 'Profile Was Updated!'];
    }

    public function deleteUserImage(User $user): void
    {
        $oldFileName = $user->user_image;
        $user->user_image = null;
        $user->save();

        if (! empty($oldFileName)) {
            ImageService::deleteImage($oldFileName);
        }
    }

    public function updateAdminProfile(User $user, array $data, ?UploadedFile $image = null): void
    {
        $user->name = $data['name'];
        $user->address = $data['address'] ?? null;
        $user->phone = $data['phone'] ?? null;
        $user->mobile = $data['mobile'] ?? null;
        $user->email = $data['email'];

        if ($image) {
            $oldFileName = $user->user_image;
            $user->user_image = ImageService::saveImage($image);

            if (! empty($oldFileName) && $oldFileName !== $user->user_image) {
                ImageService::deleteImage($oldFileName);
            }
        }

        if (! empty($data['role'])) {
            $roleName = Role::findOrFail($data['role'])->name;
            $user->manager_status = $roleName === 'Manager'
                ? UserManagerStatus::Yes->value
                : UserManagerStatus::No->value;
            $user->save();
            $user->syncRoles($roleName);

            return;
        }

        $user->save();
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function assignManager(User $user): array
    {
        if ($user->hasRole('Manager')) {
            return ['ok' => false, 'message' => $user->name.' is already a manager.'];
        }

        $user->manager_status = UserManagerStatus::Yes->value;
        $user->save();

        $role = Role::findOrCreate('Manager', 'web');
        $user->syncRoles($role);

        return ['ok' => true, 'message' => 'User has been assigned as manager.'];
    }

    /* ---------------------------------------------------------------------
     | Helpers
     | -------------------------------------------------------------------*/

    protected function normalizeUrl(string $url): string
    {
        return strpos($url, 'http') !== 0 ? 'http://'.$url : $url;
    }

    protected function storeBase64Image(string $base64): string
    {
        $destination = public_path('common/images/');
        File::ensureDirectoryExists($destination);

        return base64_to_jpeg($base64, $destination);
    }

    protected function deleteUserImageFile(?string $fileName): void
    {
        if (! empty($fileName)) {
            ImageService::deleteImage($fileName);
        }
    }
}
