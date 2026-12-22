<?php

namespace App\Services;

use App\Enums\PropertyFeaturedStatus;
use App\Enums\PropertyVerificationStatus;
use App\Models\Property;
use App\Models\User;
use Carbon\Carbon;

class PropertyVerificationService
{
    public function __construct(protected NotificationService $notifications) {}

    public function userCanManage(Property $property, User $user): bool
    {
        $information = $property->information;

        if (! $information || ! $information->exists) {
            return false;
        }

        return (int) $information->user_id === (int) $user->id
            || (int) $information->manager_id === (int) $user->id;
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function requestVerification(Property $property, User $user): array
    {
        if (! $this->userCanManage($property, $user)) {
            return ['ok' => false, 'message' => 'You are neither the manager nor the owner of this property'];
        }

        $property->verify_status = PropertyVerificationStatus::Pending->value;
        $property->save();

        $this->notifications->notifyAdminsOfPropertyVerification($property);

        return ['ok' => true, 'message' => 'Verification Request Has Been Sent.'];
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function requestFeaturing(Property $property, User $user): array
    {
        if (! $this->userCanManage($property, $user)) {
            return ['ok' => false, 'message' => 'You are neither the manager nor the owner of this property'];
        }

        $property->feature_status = PropertyFeaturedStatus::Pending->value;
        $property->save();

        $this->notifications->notifyAdminsOfPropertyFeatureRequest($property);

        return ['ok' => true, 'message' => 'Featured Request Has Been Sent.'];
    }

    /**
     * Admin toggle: verified <-> unverified.
     */
    public function toggleVerification(Property $property): void
    {
        $property->verify_status = $property->verify_status === PropertyVerificationStatus::Verified->value
            ? PropertyVerificationStatus::Unverified->value
            : PropertyVerificationStatus::Verified->value;

        $property->verified_at = Carbon::now();
        $property->save();

        $message = $property->verify_status === PropertyVerificationStatus::Unverified->value
            ? 'Your "'.$property->title.'" property has been unverified.'
            : 'Your "'.$property->title.'" property has been verified.';

        $this->notifications->notifyUserOfPropertyStatusChange($property, $message);
    }

    public function markFeatured(Property $property): void
    {
        $property->feature_status = PropertyFeaturedStatus::Featured->value;
        $property->save();

        $message = 'Your '.$property->title.' property has been featured.';
        $this->notifications->notifyUserOfPropertyStatusChange($property, $message);
    }

    public function toggleFeatured(Property $property): void
    {
        $property->feature_status = $property->feature_status === PropertyFeaturedStatus::Featured->value
            ? PropertyFeaturedStatus::Unfeatured->value
            : PropertyFeaturedStatus::Featured->value;

        $property->save();
    }
}
