<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\ChangePasswordRequest;
use App\Http\Requests\Api\V1\ManagerRequestRequest;
use App\Http\Requests\Api\V1\UpdateContactRequest;
use App\Http\Requests\Api\V1\UpdateSocialLinksRequest;
use App\Http\Requests\Api\V1\UpdateUserRequest;
use App\Services\UserService;

class UserController extends Controller
{
    public function __construct(private readonly UserService $userService) {}

    public function getUserDetails()
    {
        return $this->userService->getUserDetails();
    }

    public function sendRequest()
    {
        return $this->userService->sendRequest(auth()->user());
    }

    public function updateUser(UpdateUserRequest $request)
    {
        return $this->userService->updateUser($request->validated(), auth()->user());
    }

    public function updateUserContact(UpdateContactRequest $request)
    {
        return $this->userService->updateContact($request->validated('phone'), auth()->user());
    }

    public function updateSocialLinks(UpdateSocialLinksRequest $request)
    {
        return $this->userService->updateSocialLinks($request->validated(), auth()->user());
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        $validated = $request->validated();

        return $this->userService->changePassword(
            $validated['old_password'],
            $validated['new_password'],
            auth()->user()
        );
    }

    public function getUserProperties()
    {
        return $this->userService->getUserProperties(auth()->user());
    }

    public function requestManager(ManagerRequestRequest $request)
    {
        return $this->userService->requestManager($request->validated(), auth()->user());
    }

    public function listManagersWithProperties()
    {
        return $this->userService->listManagersWithProperties(auth()->user());
    }

    public function editManager(ManagerRequestRequest $request)
    {
        return $this->userService->editManager($request->validated(), auth()->user());
    }

    public function deleteManager($property_id)
    {
        return $this->userService->deleteManager($property_id, auth()->user());
    }

    public function requestVerification($property_id)
    {
        return $this->userService->requestVerificationFromProperty($property_id, auth()->user());
    }

    public function requestFeaturing($property_id)
    {
        return $this->userService->requestFeaturingFromProperty($property_id, auth()->user());
    }

    public function getPropertiesWithoutManager()
    {
        return $this->userService->getPropertiesWithoutManager(auth()->user());
    }

    public function managedProperties()
    {
        return $this->userService->managedProperties(auth()->user());
    }

    public function getAllFavProperties()
    {
        return $this->userService->getAllFavProperties(auth()->user());
    }

    public function toggleFavourite($property_id)
    {
        return $this->userService->toggleFavourite($property_id, auth()->user());
    }

    public function getNotifications()
    {
        return $this->userService->getNotifications(auth()->user());
    }
}
