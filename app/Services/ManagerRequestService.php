<?php

namespace App\Services;

use App\Enums\ManagerRequestType;
use App\Enums\PropertyVerificationStatus;
use App\Models\ManagerRequest;
use App\Models\Property;
use App\Models\PropertyMoreInformation;
use App\Models\User;

class ManagerRequestService
{
    public function __construct(protected NotificationService $notifications) {}

    /* ---------------------------------------------------------------------
     | API entry points (property id supplied in request payload)
     | -------------------------------------------------------------------*/

    /**
     * @return array{ok: bool, message: string}
     */
    public function requestManagerForOwner(array $data, User $user): array
    {
        $property = Property::whereKey($data['property_id'])->ownedBy($user->id)->firstOrFail();

        return $this->requestManager($property, $user, $data['manager_email'], true);
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function editManagerForOwner(array $data, User $user): array
    {
        $property = Property::whereKey($data['property_id'])->ownedBy($user->id)->firstOrFail();

        return $this->updateManager($property, $user, $data['manager_email'], true);
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function deleteManagerForOwner($propertyId, User $user): array
    {
        $property = Property::verified()
            ->whereKey($propertyId)
            ->ownedBy($user->id)
            ->firstOrFail();

        return $this->deleteManager($property, $user, true);
    }

    /* ---------------------------------------------------------------------
     | Web (frontend) entry points
     | -------------------------------------------------------------------*/

    public function requestManagerForWeb(Property $property, User $user, string $managerEmail): array
    {
        return $this->requestManager($property, $user, $managerEmail, false);
    }

    public function updateManagerForWeb(Property $property, User $user, string $managerEmail): array
    {
        return $this->updateManager($property, $user, $managerEmail, false);
    }

    public function deleteManagerForWeb(Property $property, User $user): array
    {
        return $this->deleteManager($property, $user, false);
    }

    /* ---------------------------------------------------------------------
     | Core business operations
     | -------------------------------------------------------------------*/

    /**
     * @return array{ok: bool, message: string}
     */
    public function requestManager(Property $property, User $user, string $managerEmail, bool $requireVerified = true): array
    {
        if ($requireVerified && $property->verify_status !== PropertyVerificationStatus::Verified->value) {
            return ['ok' => false, 'message' => 'Please verify your property first.'];
        }

        $manager = $this->findManagerByEmail($managerEmail);

        if (! $manager) {
            return [
                'ok' => false,
                'message' => 'Please enter a valid manager email. There is no manager with this email.',
            ];
        }

        $propertyInfo = PropertyMoreInformation::where('property_id', $property->id)->firstOrFail();
        $propertyInfo->manager_id = $manager->id;
        $propertyInfo->isApprovedManager = false;
        $propertyInfo->save();

        $managerRequest = $this->requestFor($property, $user);

        $managerRequest->property_id = $property->id;
        $managerRequest->user_id = $user->id;
        $managerRequest->manager_id = $manager->id;
        $managerRequest->request_type = ManagerRequestType::CreateManager->value;
        $managerRequest->isCompleted = false;
        $managerRequest->save();

        $this->notifications->notifyAdminsOfManagerRequest($user, ManagerRequestType::CreateManager, $property);

        return ['ok' => true, 'message' => $manager->name.' Has Been Requested As A Manager'];
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function updateManager(Property $property, User $user, string $managerEmail, bool $requireVerified = true): array
    {
        if ($requireVerified && $property->verify_status !== PropertyVerificationStatus::Verified->value) {
            return ['ok' => false, 'message' => 'Please verify your property first.'];
        }

        $manager = $this->findManagerByEmail($managerEmail);

        if (! $manager) {
            return [
                'ok' => false,
                'message' => 'Please enter a valid manager email. There is no manager with this email.',
            ];
        }

        $propertyInfo = PropertyMoreInformation::where('property_id', $property->id)->firstOrFail();

        $alreadyManager = User::role('Manager')->whereKey($propertyInfo->manager_id)->first();

        if ($alreadyManager && $manager->email === $alreadyManager->email) {
            return ['ok' => false, 'message' => $manager->name.' Is Already A Manager'];
        }

        $propertyInfo->manager_id = $manager->id;
        $propertyInfo->isApprovedManager = false;
        $propertyInfo->save();

        $managerRequest = $this->requestFor($property, $user);

        $managerRequest->property_id = $property->id;
        $managerRequest->user_id = $user->id;
        $managerRequest->manager_id = $manager->id;
        $managerRequest->request_type = ManagerRequestType::UpdateManager->value;
        $managerRequest->isCompleted = false;
        $managerRequest->save();

        $this->notifications->notifyAdminsOfManagerRequest($user, ManagerRequestType::UpdateManager, $property);

        return ['ok' => true, 'message' => $manager->name.' Has Been Requested To Be New Manager.'];
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function deleteManager(Property $property, User $user, bool $requireVerified = true): array
    {
        if ($requireVerified && $property->verify_status !== PropertyVerificationStatus::Verified->value) {
            return ['ok' => false, 'message' => 'Please verify your property first.'];
        }

        $propertyInfo = PropertyMoreInformation::where('property_id', $property->id)->firstOrFail();
        $propertyInfo->isApprovedManager = false;
        $propertyInfo->save();

        $managerRequest = $this->requestFor($property, $user);

        $managerRequest->property_id = $property->id;
        $managerRequest->user_id = $user->id;
        $managerRequest->manager_id = $propertyInfo->manager_id;
        $managerRequest->request_type = ManagerRequestType::DeleteManager->value;
        $managerRequest->isCompleted = false;
        $managerRequest->save();

        $this->notifications->notifyAdminsOfManagerRequest($user, ManagerRequestType::DeleteManager, $property);

        return ['ok' => true, 'message' => 'Manager Has Been Requested To Remove'];
    }

    /**
     * Admin completes (or re-opens) a manager request.
     *
     * @return array{ok: bool, message: string}
     */
    public function completeRequest(ManagerRequest $managerRequest, bool $completed): array
    {
        $property = Property::find($managerRequest->property_id);
        $propertyInfo = $property
            ? PropertyMoreInformation::where('property_id', $property->id)->first()
            : null;

        if (! $property || ! $propertyInfo) {
            return ['ok' => false, 'message' => 'Property Not Found'];
        }

        if ($completed) {
            if ($managerRequest->request_type === ManagerRequestType::DeleteManager->value) {
                $propertyInfo->isApprovedManager = false;
                $propertyInfo->manager_id = null;
                $propertyInfo->save();

                $managerRequest->delete();

                return ['ok' => true, 'message' => 'Request Completed'];
            }

            $managerRequest->isCompleted = true;
            $propertyInfo->isApprovedManager = true;
            $propertyInfo->save();
            $managerRequest->save();

            $this->notifications->notifyUserOfCompletedManagerRequest($property);
            $this->notifications->notifyManagerOfAssignment($property);

            return ['ok' => true, 'message' => 'Request Completed'];
        }

        $managerRequest->isCompleted = false;
        $propertyInfo->isApprovedManager = false;
        $propertyInfo->save();
        $managerRequest->save();

        return ['ok' => true, 'message' => 'Request Re-opened'];
    }

    protected function findManagerByEmail(string $email): ?User
    {
        return User::role('Manager')->where('email', $email)->first();
    }

    /**
     * Existing pending request row for a property/owner pair, or a new model.
     */
    protected function requestFor(Property $property, User $user): ManagerRequest
    {
        return ManagerRequest::where('user_id', $user->id)
            ->where('property_id', $property->id)
            ->first() ?: new ManagerRequest;
    }
}
