<?php

namespace App\Services;

use App\CustomServices\ImageService;
use App\Enums\PropertyVerificationStatus;
use App\Http\Resources\Collection\MinimalPropertyCollection;
use App\Http\Resources\Collection\PropertyRequestCollection;
use App\Http\Resources\MinimalPropertyResource;
use App\Http\Resources\PropertyDocumentResource;
use App\Http\Resources\PropertyFeatureResource;
use App\Http\Resources\PropertyFloorResource;
use App\Http\Resources\PropertyInfoResource;
use App\Http\Resources\PropertyResource;
use App\Http\Resources\PropertyReviewResource;
use App\Http\Resources\PropertyStatusResource;
use App\Http\Resources\PropertyTypeResource;
use App\Models\Property;
use App\Models\PropertyAddress;
use App\Models\PropertyCategory;
use App\Models\PropertyDocument;
use App\Models\PropertyFeature;
use App\Models\PropertyFloorPlan;
use App\Models\PropertyGallery;
use App\Models\PropertyMoreInformation;
use App\Models\PropertyRequest;
use App\Models\PropertyReview;
use App\Models\PropertyStatus;
use App\Models\PropertySubCategory;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PropertyService
{
    public function __construct(protected NotificationService $notifications) {}

    /* ---------------------------------------------------------------------
     | API listing / detail / dashboard
     | -------------------------------------------------------------------*/

    public function authenticateBearer(?string $bearerToken): void
    {
        if ($bearerToken === null) {
            return;
        }

        if (! User::where('api_token', $bearerToken)->exists()) {
            throw new \RuntimeException('User unauthenticated.');
        }
    }

    public function getAllProperties(?string $bearerToken = null)
    {
        if ($bearerToken !== null && ! User::where('api_token', $bearerToken)->exists()) {
            return sendResponse('User unauthenticated.', true, 200);
        }

        return new MinimalPropertyCollection(Property::verified()->get());
    }

    public function getDashboardProperties()
    {
        return response()->json([
            'data' => [
                [
                    'title' => 'Featured Properties',
                    'properties' => $this->getFeaturedProperties(),
                ],
                [
                    'title' => 'New Properties',
                    'properties' => $this->getNewProperties(),
                ],
                [
                    'title' => 'Trending Properties',
                    'properties' => $this->getTrendingProperties(),
                ],
            ],
            'error' => false,
            'code' => 200,
        ]);
    }

    public function getPropertyDetail($id, ?string $bearerToken = null)
    {
        if ($bearerToken !== null && ! User::where('api_token', $bearerToken)->exists()) {
            return sendResponse('User unauthenticated.', true, 200);
        }

        // $id can be either the primary key or the slug.
        $property = Property::find($id) ?: Property::where('slug', $id)->first();

        if (! $property) {
            return sendResponse('Property not found.', true, 404);
        }

        $relatedProperties = Property::verified()
            ->where('property_subcategory_id', $property->property_subcategory_id)
            ->where('slug', '!=', $property->slug)
            ->take(8)
            ->get();

        $property->view_count = ((int) $property->view_count) + 1;
        $property->save();

        return response()->json([
            'data' => [
                'property' => new PropertyResource($property),
                'related_properties' => MinimalPropertyResource::collection($relatedProperties),
                'reviews' => PropertyReviewResource::collection($property->reviews),
            ],
            'error' => false,
            'code' => 200,
        ]);
    }

    public function filterProperties(array $filters)
    {
        $properties = Property::query()
            ->with(['address.province', 'address.district', 'address.municipal'])
            ->verified()
            ->bySaleStatus($filters['status'] ?? null)
            ->bySubCategory($filters['type'] ?? null)
            ->withBedrooms($filters['bedrooms'] ?? null)
            ->withBathrooms($filters['bathrooms'] ?? null)
            ->priceBetween($filters['min_price'] ?? null, $filters['max_price'] ?? null)
            ->areaBetween($filters['min_area'] ?? null, $filters['max_area'] ?? null)
            ->inMunicipality($filters['address'] ?? null)
            ->withFeatures($filters['additional_features'] ?? [])
            ->search($filters['search_key'] ?? null)
            ->get();

        $properties = $properties->sortBy('title')
            ->sortBy('address.province.province_name')
            ->sortBy('address.district.district_name')
            ->sortBy('address.municipal.municipal_name')
            ->sortBy('address.address')
            ->sortBy('description');

        return new MinimalPropertyCollection($properties);
    }

    /* ---------------------------------------------------------------------
     | API property create / update
     | -------------------------------------------------------------------*/

    public function saveApiProperty(array $data, bool $isUpdate)
    {
        $property = $isUpdate
            ? Property::findOrFail($data['property_id'])
            : new Property;

        $user = auth()->user();

        if ($isUpdate) {
            $information = $property->information;

            if (! $information
                || ((int) $user->id !== (int) $information->user_id
                    && (int) $user->id !== (int) $information->manager_id)) {
                return sendResponse('You are neither the manager nor the owner of this property', true, 404);
            }
        } else {
            $property->property_id = $property->generatePropertyId();
        }

        $property->title = ucwords(strtolower($data['title']));
        $property->slug = Str::slug($data['title'], '-');
        $property->property_category_id = $data['category_id'];
        $property->property_subcategory_id = $data['sub_category_id'];
        $property->property_status_id = $data['property_status_id'];

        $additionalFeatures = array_values(array_filter((array) ($data['additional_features'] ?? [])));
        $property->additional_features = empty($additionalFeatures) ? null : json_encode($additionalFeatures);

        $property->status = filter_var($data['status'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $property->description = $data['description'] ?? null;
        $property->price = $data['price'];
        $property->price_postfix = ucwords(strtolower($data['price_postfix'] ?? ''));
        $property->area_size = $data['area_size'];
        $property->area_size_postfix = ucwords(strtolower($data['area_size_postfix']));
        $property->bedrooms = $data['bedrooms'] ?? null;
        $property->bathrooms = $data['bathrooms'] ?? null;
        $property->garages = $data['garages'] ?? null;
        $property->year_built = $data['year_built'] ?? null;
        $property->front_face = $data['front_face'] ?? null;
        $property->back_face = $data['back_face'] ?? null;

        if (! empty($data['featured_image'])) {
            if ($isUpdate && $property->featured_image) {
                ImageService::deleteImage($property->featured_image);
            }

            $destination = $this->imagesDirectory();
            $filename = base64_to_jpeg($data['featured_image'], $destination);

            File::ensureDirectoryExists($destination.'small');
            File::ensureDirectoryExists($destination.'medium');
            $raw = $this->decodeBase64($data['featured_image']);
            file_put_contents($destination.'small/'.$filename, $raw);
            file_put_contents($destination.'medium/'.$filename, $raw);

            $property->featured_image = $filename;
        }

        // Existing compatibility behaviour: API-created properties are
        // considered verified immediately.
        $property->verify_status = PropertyVerificationStatus::Verified->value;

        $property->save();

        if (! empty($data['address']) && ! empty($data['latitude']) && ! empty($data['longitude'])) {
            $propertyAddress = $isUpdate ? ($property->address ?: new PropertyAddress) : new PropertyAddress;

            $propertyAddress->property_id = $property->id;
            $propertyAddress->address = $data['address'];
            $propertyAddress->latitude = $data['latitude'];
            $propertyAddress->longitude = $data['longitude'];
            $propertyAddress->province_id = $data['province_id'];
            $propertyAddress->district_id = $data['district_id'];
            $propertyAddress->municipality_id = $data['municipality_id'];
            $propertyAddress->save();
        }

        $featureIds = array_filter((array) ($data['property_features'] ?? []));

        if ($isUpdate) {
            $property->propertyFeatures()->sync($featureIds);
        } elseif (! empty($featureIds)) {
            $property->propertyFeatures()->attach($featureIds);
        }

        if (! empty($data['gallery_images']) && is_array($data['gallery_images'])) {
            $destination = $this->imagesDirectory();

            foreach ($data['gallery_images'] as $galleryImage) {
                $filename = base64_to_jpeg($galleryImage, $destination);
                $gallery = new PropertyGallery;
                $gallery->image = $filename;
                $property->images()->save($gallery);
            }
        }

        if (! $isUpdate) {
            $propertyInfo = new PropertyMoreInformation;
            $propertyInfo->user_id = $user->id;
            $propertyInfo->property_id = $property->id;
            $propertyInfo->owner_name = $data['owner_name'] ?? null;
            $propertyInfo->owner_address = $data['owner_address'] ?? null;
            $propertyInfo->owner_contact = $data['owner_contact'] ?? null;
            $propertyInfo->ref_owner_name_1 = $data['ref_owner_name_1'] ?? null;
            $propertyInfo->ref_owner_phone_1 = $data['ref_owner_phone_1'] ?? null;
            $propertyInfo->ref_owner_name_2 = $data['ref_owner_name_2'] ?? null;
            $propertyInfo->ref_owner_phone_2 = $data['ref_owner_phone_2'] ?? null;
            $propertyInfo->yt_url = $data['yt_url'] ?? null;
            $propertyInfo->yt_title = $data['yt_title'] ?? null;
            $propertyInfo->private_note = $data['private_note'] ?? null;
            $propertyInfo->message = $data['message'] ?? null;
            $propertyInfo->save();
        }

        return new PropertyResource($property);
    }

    /* ---------------------------------------------------------------------
     | Reviews
     | -------------------------------------------------------------------*/

    public function getUserRating($propertyId, User $user)
    {
        $review = PropertyReview::where([
            'property_id' => $propertyId,
            'user_id' => $user->id,
        ])->first();

        if ($review) {
            return new PropertyReviewResource($review);
        }

        return sendResponse('No reivew submitted.', true, 404);
    }

    public function rateProperty(array $data, User $user)
    {
        $property = Property::findOrFail($data['property_id']);
        $information = $property->information;
        $notifyUser = $information && $information->exists ? $information->user : null;

        if ($notifyUser && ! $notifyUser->exists) {
            $notifyUser = null;
        }

        $review = PropertyReview::where([
            'property_id' => $property->id,
            'user_id' => $user->id,
        ])->first();

        if ($review) {
            $review->client_message = $data['comment'] ?? null;
            $review->client_rating = $data['rating'] ?? null;
            $review->save();

            $msg = $user->name.' has edited rating for your property '.$property->title.'.';

            $androidMessage = [
                'message' => $msg,
                'user_id' => $user->id,
                'user_image' => $user->user_image,
                'property_id' => $property->id,
                'property_slug' => $property->slug,
                'notification_type' => 'PropertyReview',
            ];

            $this->notifications->sendUserNotification(
                $msg,
                route('fe.singleProperty', $property->slug),
                $user->user_image,
                $notifyUser,
                $androidMessage
            );
            $this->notifications->pushAndroid($notifyUser, $msg, $androidMessage);

            return new PropertyReviewResource($review);
        }

        $review = new PropertyReview;
        $review->property_id = $property->id;
        $review->user_id = $user->id;
        $review->client_message = $data['comment'] ?? null;
        $review->client_rating = $data['rating'] ?? null;
        $review->status = 0;
        $review->save();

        $msg = $user->name.' has rated your property '.$property->title.'.';

        $androidMessage = [
            'message' => $msg,
            'user_id' => $user->id,
            'property_image' => $property->featured_image,
            'property_id' => $property->id,
            'property_slug' => $property->slug,
            'notification_type' => 'PropertyReview',
        ];

        $this->notifications->sendUserNotification(
            $msg,
            route('fe.singleProperty', $property->slug),
            $user->user_image,
            $notifyUser,
            $androidMessage
        );
        $this->notifications->pushAndroid($notifyUser, $msg, $androidMessage);

        return new PropertyReviewResource($review);
    }

    public function deleteGalleryImage($imageId)
    {
        $image = PropertyGallery::findOrFail($imageId);
        $oldFileName = $image->image;
        $image->delete();

        if (! empty($oldFileName)) {
            ImageService::deleteImage($oldFileName);
        }

        return sendResponse('Image has been deleted.');
    }

    /* ---------------------------------------------------------------------
     | Metadata / information / floors / documents
     | -------------------------------------------------------------------*/

    public function getPropertyDetails()
    {
        return response()->json([
            'data' => [
                'property_features' => PropertyFeatureResource::collection(PropertyFeature::all()),
                'property_status' => PropertyStatusResource::collection(PropertyStatus::all()),
                'property_types' => PropertyTypeResource::collection(PropertyCategory::with('propertySubCategories')->get()),
            ],
            'error' => false,
            'code' => 200,
        ]);
    }

    public function updatePropertyInformation(array $data, User $user)
    {
        $property = Property::find($data['property_id']);

        if (! $property) {
            return sendResponse('Property not found.', true, 404);
        }

        $information = $property->information;

        if (! $information
            || ! $information->exists
            || ((int) $user->id !== (int) $information->user_id
                && (int) $user->id !== (int) $information->manager_id)) {
            return sendResponse('You are neither the manager nor the owner of this property', true, 404);
        }

        $information->owner_name = $data['owner_name'] ?? null;
        $information->owner_address = $data['owner_address'] ?? null;
        $information->owner_contact = $data['owner_contact'] ?? null;
        $information->ref_owner_name_1 = $data['ref_owner_name_1'] ?? null;
        $information->ref_owner_phone_1 = $data['ref_owner_phone_1'] ?? null;
        $information->ref_owner_name_2 = $data['ref_owner_name_2'] ?? null;
        $information->ref_owner_phone_2 = $data['ref_owner_phone_2'] ?? null;
        $information->yt_url = $data['yt_url'] ?? null;
        $information->yt_title = $data['yt_title'] ?? null;
        $information->private_note = $data['private_note'] ?? null;
        $information->message = $data['message'] ?? null;
        $information->save();

        $property->verify_status = PropertyVerificationStatus::Pending->value;
        $property->save();

        $this->notifications->notifyAdminsOfPropertyVerification($property);

        return new PropertyInfoResource($information);
    }

    public function getFloor($propertyId, $floorId)
    {
        $property = Property::find($propertyId);
        $floor = $property ? $property->floors()->where('id', $floorId)->first() : null;

        if ($floor) {
            return new PropertyFloorResource($floor);
        }

        return sendResponse('Floor not found.', true, 404);
    }

    public function addNewFloor(array $data, User $user)
    {
        $property = Property::find($data['property_id']);

        if (! $property) {
            return sendResponse('Property not found.', true, 404);
        }

        if (! $this->canManageProperty($property, $user)) {
            return sendResponse('You are neither the manager nor the owner of this property', true, 200);
        }

        $floor = new PropertyFloorPlan;
        $this->fillFloor($floor, $data);

        if (! empty($data['floor_image'])) {
            $floor->floor_image = base64_to_jpeg($data['floor_image'], $this->imagesDirectory());
        }

        $property->floors()->save($floor);

        return new PropertyFloorResource($floor);
    }

    public function updateFloor(array $data, User $user)
    {
        $property = Property::find($data['property_id']);

        if (! $property) {
            return sendResponse('Property not found.', true, 404);
        }

        if (! $this->canManageProperty($property, $user)) {
            return sendResponse('You are neither the manager nor the owner of this property', true, 200);
        }

        $floor = PropertyFloorPlan::findOrFail($data['floor_id']);
        $this->fillFloor($floor, $data);

        if (! empty($data['floor_image'])) {
            if ($floor->floor_image) {
                ImageService::deleteImage($floor->floor_image);
            }

            $floor->floor_image = base64_to_jpeg($data['floor_image'], $this->imagesDirectory());
        }

        $property->floors()->save($floor);

        $property->verify_status = PropertyVerificationStatus::Pending->value;
        $property->save();

        $this->notifications->notifyAdminsOfPropertyVerification($property);

        return new PropertyFloorResource($floor);
    }

    public function deleteFloor($propertyId, $floorId)
    {
        $property = Property::find($propertyId);

        if ($property && $property->floors()->where('id', $floorId)->delete()) {
            return sendResponse('Your floor has been deleted.', false, 200);
        }

        return sendResponse('Something went wrong. Please try again.', true, 404);
    }

    public function requestPropertyDetails(array $data)
    {
        $propertyRequest = new PropertyRequest;
        $propertyRequest->property_id = $data['property_id'];
        $propertyRequest->name = $data['full_name'];
        $propertyRequest->email = $data['email'];
        $propertyRequest->phone = $data['phone'];
        $propertyRequest->address = $data['address'];
        $propertyRequest->message = $data['message'];
        $propertyRequest->save();

        return sendResponse('We have recived your request and will mail the details about the property to you. Thank you. Keep in touch.');
    }

    public function getPropertyRequests($propertyId)
    {
        return new PropertyRequestCollection(PropertyRequest::where('property_id', $propertyId)->get());
    }

    public function uploadPropertyDocuments(array $data)
    {
        $property = Property::findOrFail($data['property_id']);

        $propertyDocument = PropertyDocument::where('property_id', $property->id)->first()
            ?: new PropertyDocument;

        $propertyDocument->property_id = $property->id;

        $documentFields = ['lal_purja', 'ghar_naksa', 'trace_naksa', 'blueprint', 'charkilla', 'tax_receipt'];

        foreach ($documentFields as $field) {
            if (empty($data[$field])) {
                continue;
            }

            if ($propertyDocument->{$field}) {
                ImageService::deleteImage($propertyDocument->{$field});
            }

            $propertyDocument->{$field} = base64_to_jpeg($data[$field], $this->imagesDirectory());
        }

        $propertyDocument->save();

        $property->verify_status = PropertyVerificationStatus::Pending->value;
        $property->save();

        $this->notifications->notifyAdminsOfPropertyVerification($property);

        return sendResponse('Property Documents Has Been Updated!');
    }

    public function getPropertyDocuments($propertyId)
    {
        $property = Property::find($propertyId);

        if ($property && $property->document) {
            return new PropertyDocumentResource($property->document);
        }

        return sendResponse('No document found', true, 200);
    }

    /* ---------------------------------------------------------------------
     | Dashboard collections
     | -------------------------------------------------------------------*/

    public function getFeaturedProperties()
    {
        $properties = Property::verified()->featured()->latest()->take(8)->get();

        return MinimalPropertyResource::collection($properties);
    }

    public function getNewProperties()
    {
        $properties = Property::verified()->unfeatured()->latest()->take(8)->get();

        return MinimalPropertyResource::collection($properties);
    }

    public function getTrendingProperties()
    {
        $properties = Property::verified()->featured()->trending()->take(8)->get();

        return MinimalPropertyResource::collection($properties);
    }

    /* ---------------------------------------------------------------------
     | Frontend search helpers
     | -------------------------------------------------------------------*/

    public function homeSearch(array $filters)
    {
        $minPrice = $filters['min_price'] ?? null;
        $maxPrice = $filters['max_price'] ?? null;

        return Property::query()
            ->inMunicipality($filters['municipal'] ?? null)
            ->bySubCategory($filters['property_type'] ?? null)
            ->when($minPrice !== null && $maxPrice !== null, function ($query) use ($minPrice, $maxPrice) {
                $query->whereBetween('price', [$minPrice, $maxPrice]);
            })
            ->verified()
            ->latest()
            ->get();
    }

    public function navSearch(?string $keyword, $municipal = null)
    {
        return Property::query()
            ->inMunicipality($municipal)
            ->titleLike($keyword)
            ->verified()
            ->latest()
            ->get();
    }

    public function advanceSearch(array $filters)
    {
        $minPrice = $filters['min_price'] ?? null;
        $maxPrice = $filters['max_price'] ?? null;
        $minArea = $filters['min_area'] ?? null;
        $maxArea = $filters['max_area'] ?? null;

        $query = Property::query()
            ->withFeatures($filters['features'] ?? [])
            ->inMunicipality($filters['municipal'] ?? null)
            ->bySaleStatus($filters['sale_status'] ?? null)
            ->bySubCategory($filters['property_type'] ?? null)
            ->withBedrooms($filters['bedrooms'] ?? null)
            ->withBathrooms($filters['bathrooms'] ?? null);

        if ($minPrice !== null && $maxPrice !== null) {
            $query->whereBetween('price', [$minPrice, $maxPrice]);
        }

        if ($minArea !== null && $maxArea !== null) {
            $query->whereBetween('area_size', [$minArea, $maxArea]);
        }

        // Legacy quirk preserved: unverified properties are only filtered out
        // when no explicit sort option is supplied.
        switch ($filters['sort_by'] ?? null) {
            case 'newest':
                $query->latest();
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'high_to_low':
                $query->orderBy('price', 'desc');
                break;
            case 'low_to_high':
                $query->orderBy('price', 'asc');
                break;
            default:
                $query->verified()->latest();
        }

        return $query->paginate(15);
    }

    /* ---------------------------------------------------------------------
     | Web (frontend) property CRUD
     | -------------------------------------------------------------------*/

    public function userProperties(User $user, int $perPage = 10)
    {
        return Property::with(['address'])
            ->ownedBy($user->id)
            ->latest()
            ->paginate($perPage);
    }

    public function storeWebProperty(
        array $data,
        User $user,
        ?UploadedFile $featuredImage = null,
        array $galleryImages = []
    ): Property {
        [$categoryId, $subCategoryId] = $this->splitPropertyType($data['property_type']);

        $property = new Property;
        $property->property_id = $property->generatePropertyId();
        $property->title = ucwords(strtolower($data['title']));
        $property->slug = Str::slug($data['title'], '-');
        $property->property_category_id = $categoryId;
        $property->property_subcategory_id = $subCategoryId;
        $property->property_status_id = $data['property_status'];
        $property->additional_features = $this->encodeAdditionalFeatures($data['additional_features'] ?? []);
        $property->description = $data['description'];
        $property->price = $data['price'];
        $property->price_postfix = ucwords(strtolower($data['price_postfix'] ?? ''));
        $property->area_size = $data['area_size'];
        $property->area_size_postfix = ucwords(strtolower($data['area_size_postfix']));
        $property->front_face = $data['front_face'] ?? null;
        $property->back_face = $data['back_face'] ?? null;

        if ($featuredImage) {
            $property->featured_image = ImageService::saveMultipleSizeImage($featuredImage);
        }

        $property->verify_status = PropertyVerificationStatus::Verified->value;
        $property->save();

        $this->savePropertyInformation($property, $data, $user);
        $this->savePropertyAddress($property, $data);

        $subCategory = PropertySubCategory::find($property->property_subcategory_id);

        if ($subCategory && $subCategory->slug !== 'land') {
            $property->bedrooms = $data['bedrooms'] ?? null;
            $property->bathrooms = $data['bathrooms'] ?? null;
            $property->garages = $data['garages'] ?? null;
            $property->year_built = $data['year_built'] ?? null;
            $property->save();

            $features = array_filter((array) ($data['property_features'] ?? []));
            if (! empty($features)) {
                $property->propertyFeatures()->attach($features);
            }
        }

        $this->saveGalleryImages($property, $galleryImages);

        return $property;
    }

    public function updateWebProperty(
        Property $property,
        array $data,
        ?UploadedFile $featuredImage = null,
        array $galleryImages = []
    ): Property {
        [$categoryId, $subCategoryId] = $this->splitPropertyType($data['property_type']);

        $property->title = ucwords(strtolower($data['title']));
        $property->slug = Str::slug($data['title'], '-');
        $property->property_category_id = $categoryId;
        $property->property_subcategory_id = $subCategoryId;
        $property->property_status_id = $data['property_status'];
        $property->additional_features = $this->encodeAdditionalFeatures($data['additional_features'] ?? []);
        $property->description = $data['description'];
        $property->price = $data['price'];
        $property->price_postfix = ucwords(strtolower($data['price_postfix'] ?? ''));
        $property->area_size = $data['area_size'];
        $property->area_size_postfix = ucwords(strtolower($data['area_size_postfix']));
        $property->front_face = $data['front_face'] ?? null;
        $property->back_face = $data['back_face'] ?? null;

        if ($featuredImage) {
            $oldFileName = $property->featured_image;
            $property->featured_image = ImageService::saveMultipleSizeImage($featuredImage);

            if (! empty($oldFileName) && $oldFileName !== $property->featured_image) {
                ImageService::deleteMultipleSizeImage($oldFileName);
            }
        }

        // Legacy behaviour: properties edited by their owner remain verified.
        $property->verify_status = PropertyVerificationStatus::Verified->value;
        $property->save();

        $this->savePropertyAddress($property, $data);

        $subCategory = PropertySubCategory::find($property->property_subcategory_id);

        if ($subCategory && $subCategory->slug !== 'land') {
            $property->bedrooms = $data['bedrooms'] ?? null;
            $property->bathrooms = $data['bathrooms'] ?? null;
            $property->garages = $data['garages'] ?? null;
            $property->year_built = $data['year_built'] ?? null;
            $property->save();

            $property->propertyFeatures()->sync(array_filter((array) ($data['property_features'] ?? [])));
        }

        $this->saveGalleryImages($property, $galleryImages);

        return $property;
    }

    public function deleteWebProperty(Property $property): void
    {
        if (! empty($property->featured_image)) {
            ImageService::deleteMultipleSizeImage($property->featured_image);
        }

        $property->propertyFeatures()->detach();

        PropertyAddress::where('property_id', $property->id)->delete();

        foreach (PropertyGallery::where('property_id', $property->id)->get() as $gallery) {
            if (! empty($gallery->image)) {
                ImageService::deleteImage($gallery->image);
            }
        }
        PropertyGallery::where('property_id', $property->id)->delete();

        foreach (PropertyFloorPlan::where('property_id', $property->id)->get() as $floorPlan) {
            if (! empty($floorPlan->floor_image)) {
                ImageService::deleteImage($floorPlan->floor_image);
            }
        }
        PropertyFloorPlan::where('property_id', $property->id)->delete();

        foreach (PropertyDocument::where('property_id', $property->id)->get() as $document) {
            foreach (['lal_purja', 'ghar_naksa', 'trace_naksa', 'blueprint', 'charkilla', 'tax_receipt'] as $field) {
                if (! empty($document->{$field})) {
                    ImageService::deleteImage($document->{$field});
                }
            }
        }
        PropertyDocument::where('property_id', $property->id)->delete();

        PropertyMoreInformation::where('property_id', $property->id)->delete();
        PropertyReview::where('property_id', $property->id)->delete();

        $property->delete();
    }

    public function removeFeaturedImage(Property $property): void
    {
        $oldFileName = $property->featured_image;
        $property->featured_image = null;
        $property->save();

        if (! empty($oldFileName)) {
            ImageService::deleteMultipleSizeImage($oldFileName);
        }
    }

    /* ---------------------------------------------------------------------
     | Frontend floor plans / information / reviews / documents / requests
     | -------------------------------------------------------------------*/

    public function storeWebFloor(Property $property, array $data, ?UploadedFile $image = null): PropertyFloorPlan
    {
        $floor = new PropertyFloorPlan;
        $floor->property_id = $property->id;
        $floor->floor_title = ucwords(strtolower($data['floor_title']));
        $floor->floor_description = $data['floor_description'];
        $floor->floor_price = $data['floor_price'];
        $floor->floor_price_postfix = $data['floor_price_postfix'] ?? null;
        $floor->floor_area_size = $data['floor_area_size'];
        $floor->floor_area_size_postfix = $data['floor_area_size_postfix'];
        $floor->floor_bedrooms = $data['floor_bedrooms'];
        $floor->floor_bathrooms = $data['floor_bathrooms'];

        if ($image) {
            $floor->floor_image = ImageService::saveImage($image);
        }

        $floor->save();

        $this->markPendingVerification($property);

        return $floor;
    }

    public function updateWebFloor(
        Property $property,
        PropertyFloorPlan $floor,
        array $data,
        ?UploadedFile $image = null
    ): PropertyFloorPlan {
        $floor->floor_title = $data['floor_title'];
        $floor->floor_description = $data['floor_description'];
        $floor->floor_price = $data['floor_price'];
        $floor->floor_price_postfix = $data['floor_price_postfix'] ?? null;
        $floor->floor_area_size = $data['floor_area_size'];
        $floor->floor_area_size_postfix = $data['floor_area_size_postfix'];
        $floor->floor_bedrooms = $data['floor_bedrooms'];
        $floor->floor_bathrooms = $data['floor_bathrooms'];

        if ($image) {
            $oldFileName = $floor->floor_image;
            $floor->floor_image = ImageService::saveImage($image);

            if (! empty($oldFileName) && $oldFileName !== $floor->floor_image) {
                ImageService::deleteImage($oldFileName);
            }
        }

        $floor->save();

        $this->markPendingVerification($property);

        return $floor;
    }

    public function deleteWebFloor(Property $property, $floorId): void
    {
        $floor = PropertyFloorPlan::where('property_id', $property->id)->where('id', $floorId)->firstOrFail();

        if (! empty($floor->floor_image)) {
            ImageService::deleteImage($floor->floor_image);
        }

        $floor->delete();
    }

    public function updateWebPropertyInformation(Property $property, array $data, ?User $user = null): PropertyMoreInformation
    {
        $information = PropertyMoreInformation::where('property_id', $property->id)->first()
            ?: new PropertyMoreInformation;

        if ($user) {
            $information->user_id = $user->id;
        }
        $information->property_id = $property->id;
        $information->owner_name = $data['owner_name'];
        $information->owner_address = $data['owner_address'];
        $information->owner_contact = $data['owner_contact'];
        $information->ref_owner_name_1 = $data['ref_owner_name_1'] ?? null;
        $information->ref_owner_phone_1 = $data['ref_owner_phone_1'] ?? null;
        $information->ref_owner_name_2 = $data['ref_owner_name_2'] ?? null;
        $information->ref_owner_phone_2 = $data['ref_owner_phone_2'] ?? null;
        $information->yt_url = $data['yt_url'] ?? null;
        $information->yt_title = $data['yt_title'] ?? null;
        $information->private_note = $data['private_note'] ?? null;
        $information->message = $data['message'] ?? null;
        $information->save();

        return $information;
    }

    public function updateFrontendPropertyInformation(Property $property, array $data, User $user): PropertyMoreInformation
    {
        $information = $this->updateWebPropertyInformation($property, $data, $user);

        $this->markPendingVerification($property);

        return $information;
    }

    public function storeWebReview(Property $property, array $data, User $user): PropertyReview
    {
        $review = new PropertyReview;
        $review->property_id = $property->id;
        $review->user_id = $user->id;
        $review->client_message = strip_tags((string) $data['client_message']);
        $review->client_rating = $data['rating'] ?? null;
        $review->status = 0;
        $review->save();

        $owner = $property->information?->user;

        if ($owner && $owner->exists && (int) $owner->id !== (int) $user->id) {
            $image = $user->user_image ?: $user->provider_image;
            $message = $user->name.' has rated your property '.$property->title.'.';

            $androidMessage = [
                'message' => $message,
                'user_id' => $user->id,
                'user_image' => photoToUrl($image, '/common/images/'),
                'property_id' => $property->id,
                'property_slug' => $property->slug,
                'notification_type' => 'PropertyReview',
            ];

            $this->notifications->sendUserNotification(
                $message,
                route('fe.singleProperty', $property->slug),
                $image,
                $owner,
                $androidMessage
            );
            $this->notifications->pushAndroid($owner, $message, $androidMessage);
        }

        return $review;
    }

    public function storeWebDocuments(Property $property, array $uploadedFiles, bool $markPending = true): PropertyDocument
    {
        $document = PropertyDocument::where('property_id', $property->id)->first()
            ?: new PropertyDocument;

        $document->property_id = $property->id;

        foreach (['lal_purja', 'ghar_naksa', 'trace_naksa', 'blueprint', 'charkilla', 'tax_receipt'] as $field) {
            if (empty($uploadedFiles[$field])) {
                continue;
            }

            if (! empty($document->{$field})) {
                ImageService::deleteImage($document->{$field});
            }

            $document->{$field} = ImageService::saveImage($uploadedFiles[$field]);
        }

        $document->save();

        if ($markPending) {
            $this->markPendingVerification($property);
        }

        return $document;
    }

    public function deleteDocumentColumn(PropertyDocument $document, string $column): void
    {
        $allowed = ['lal_purja', 'ghar_naksa', 'trace_naksa', 'blueprint', 'charkilla', 'tax_receipt'];

        if (! in_array($column, $allowed, true)) {
            return;
        }

        $oldFileName = $document->{$column};
        $document->{$column} = null;
        $document->save();

        if (! empty($oldFileName)) {
            ImageService::deleteImage($oldFileName);
        }
    }

    public function createPropertyRequest(Property $property, array $data): PropertyRequest
    {
        $request = new PropertyRequest;
        $request->property_id = $property->id;
        $request->name = $data['name'];
        $request->email = $data['email'];
        $request->phone = $data['phone'];
        $request->address = $data['address'];
        $request->message = $data['message'];
        $request->save();

        return $request;
    }

    /* ---------------------------------------------------------------------
     | Admin property CRUD
     | -------------------------------------------------------------------*/

    public function storeAdminProperty(
        array $data,
        User $owner,
        ?UploadedFile $featuredImage = null,
        array $galleryImages = []
    ): Property {
        [$categoryId, $subCategoryId] = $this->splitPropertyType($data['property_type']);

        $property = new Property;
        $property->property_id = $property->generatePropertyId();
        $property->title = ucwords(strtolower($data['title']));
        $property->slug = Str::slug($data['title'], '-');
        $property->property_category_id = $categoryId;
        $property->property_subcategory_id = $subCategoryId;
        $property->property_status_id = $data['property_status'];
        $property->additional_features = $this->encodeAdditionalFeatures($data['additional_features'] ?? []);
        $property->description = $data['description'];
        $property->price = $data['price'];
        $property->price_postfix = ucwords(strtolower((string) ($data['price_postfix'] ?? '')));
        $property->area_size = $data['area_size'];
        $property->area_size_postfix = ucwords(strtolower($data['area_size_postfix']));
        $property->bedrooms = $data['bedrooms'] ?? null;
        $property->bathrooms = $data['bathrooms'] ?? null;
        $property->garages = $data['garages'] ?? null;
        $property->year_built = $data['year_built'] ?? null;
        $property->front_face = $data['front_face'] ?? null;
        $property->back_face = $data['back_face'] ?? null;

        if ($featuredImage) {
            $property->featured_image = ImageService::saveMultipleSizeImage($featuredImage);
        }

        $property->save();

        $this->savePropertyInformation($property, $data, $owner);
        $this->savePropertyAddress($property, $data);

        $features = array_filter((array) ($data['property_features'] ?? []));
        if (! empty($features)) {
            $property->propertyFeatures()->attach($features);
        }

        $this->saveGalleryImages($property, $galleryImages);

        return $property;
    }

    public function updateAdminProperty(
        Property $property,
        array $data,
        ?UploadedFile $featuredImage = null,
        array $galleryImages = []
    ): Property {
        [$categoryId, $subCategoryId] = $this->splitPropertyType($data['property_type']);

        $property->title = ucwords(strtolower($data['title']));
        $property->slug = Str::slug($data['title'], '-');
        $property->property_category_id = $categoryId;
        $property->property_subcategory_id = $subCategoryId;
        $property->property_status_id = $data['property_status'];
        $property->additional_features = $this->encodeAdditionalFeatures($data['additional_features'] ?? []);
        $property->description = $data['description'];
        $property->price = $data['price'];
        $property->price_postfix = ucwords(strtolower((string) ($data['price_postfix'] ?? '')));
        $property->area_size = $data['area_size'];
        $property->area_size_postfix = ucwords(strtolower($data['area_size_postfix']));
        $property->bedrooms = $data['bedrooms'] ?? null;
        $property->bathrooms = $data['bathrooms'] ?? null;
        $property->garages = $data['garages'] ?? null;
        $property->year_built = $data['year_built'] ?? null;
        $property->front_face = $data['front_face'] ?? null;
        $property->back_face = $data['back_face'] ?? null;

        if ($featuredImage) {
            $oldFileName = $property->featured_image;
            $property->featured_image = ImageService::saveMultipleSizeImage($featuredImage);

            if (! empty($oldFileName) && $oldFileName !== $property->featured_image) {
                ImageService::deleteMultipleSizeImage($oldFileName);
            }
        }

        $property->save();

        $this->savePropertyAddress($property, $data);
        $property->propertyFeatures()->sync(array_filter((array) ($data['property_features'] ?? [])));
        $this->saveGalleryImages($property, $galleryImages);

        return $property;
    }

    public function updateAdminPropertyInformation(Property $property, array $data, User $owner): PropertyMoreInformation
    {
        return $this->savePropertyInformation($property, $data, $owner);
    }

    public function storeAdminFloor(Property $property, array $data, ?UploadedFile $image = null): PropertyFloorPlan
    {
        $floor = new PropertyFloorPlan;
        $floor->property_id = $property->id;
        $this->fillFloor($floor, $data);
        $floor->floor_title = ucwords(strtolower($floor->floor_title));

        if ($image) {
            $floor->floor_image = ImageService::saveImage($image);
        }

        $floor->save();

        return $floor;
    }

    public function updateAdminFloor(
        Property $property,
        PropertyFloorPlan $floor,
        array $data,
        ?UploadedFile $image = null
    ): PropertyFloorPlan {
        $this->fillFloor($floor, $data);

        if ($image) {
            $oldFileName = $floor->floor_image;
            $floor->floor_image = ImageService::saveImage($image);

            if (! empty($oldFileName) && $oldFileName !== $floor->floor_image) {
                ImageService::deleteImage($oldFileName);
            }
        }

        $floor->save();

        return $floor;
    }

    public function deleteGalleryImageById($id): void
    {
        $gallery = PropertyGallery::find($id);

        if (! $gallery) {
            return;
        }

        $oldFileName = $gallery->image;
        $gallery->delete();

        if (! empty($oldFileName)) {
            ImageService::deleteImage($oldFileName);
        }
    }

    public function managedPropertiesFor(User $manager, int $perPage = 10)
    {
        return Property::managedBy($manager->id, true)->verified()->latest()->paginate($perPage);
    }

    public function managerDashboard(User $user): array
    {
        return [
            'userPropertiesWithOutManager' => Property::ownedBy($user->id)->withoutManager()->verified()->latest()->get(),
            'userPropertiesWithManager' => Property::ownedBy($user->id)->hasManager()->latest()->paginate(10),
            'managers' => User::role('Manager')->latest()->get(),
        ];
    }

    /**
     * Reducing-balance EMI calculation used by the public calculator.
     *
     * @return array<string, float|int|string|null>
     */
    public function calculateEmi(array $data): array
    {
        $totalAmount = (float) $data['total_amount'];
        $interestRate = (float) $data['interest_rate'];
        $periodInMonths = (float) $data['period'];
        $downPayment = (float) $data['down_payment'];

        $principle = $totalAmount - $downPayment;
        $monthlyRate = $interestRate / 12 / 100;

        if ($monthlyRate <= 0 || $periodInMonths <= 0) {
            $emi = $periodInMonths > 0 ? $principle / $periodInMonths : 0;
        } else {
            $factor = pow(1 + $monthlyRate, $periodInMonths);
            $numerator = $principle * $monthlyRate * $factor;
            $denominator = $factor - 1;
            $emi = $denominator != 0 ? $numerator / $denominator : 0;
        }

        return [
            'total_amount' => $data['total_amount'],
            'interest_rate' => $data['interest_rate'],
            'period' => $data['period'],
            'down_payment' => $data['down_payment'],
            'emi' => $emi,
        ];
    }

    protected function savePropertyInformation(Property $property, array $data, User $user): PropertyMoreInformation
    {
        $information = PropertyMoreInformation::where('property_id', $property->id)->first()
            ?: new PropertyMoreInformation;

        $information->user_id = $user->id;
        $information->property_id = $property->id;
        $information->owner_name = $data['owner_name'];
        $information->owner_address = $data['owner_address'];
        $information->owner_contact = $data['owner_contact'];
        $information->ref_owner_name_1 = $data['ref_owner_name_1'] ?? null;
        $information->ref_owner_phone_1 = $data['ref_owner_phone_1'] ?? null;
        $information->ref_owner_name_2 = $data['ref_owner_name_2'] ?? null;
        $information->ref_owner_phone_2 = $data['ref_owner_phone_2'] ?? null;
        $information->yt_url = $data['yt_url'] ?? null;
        $information->yt_title = $data['yt_title'] ?? null;
        $information->private_note = $data['private_note'] ?? null;
        $information->message = $data['message'] ?? null;
        $information->save();

        return $information;
    }

    protected function savePropertyAddress(Property $property, array $data): void
    {
        if (empty($data['address']) || empty($data['latitude']) || empty($data['longitude'])) {
            return;
        }

        $address = PropertyAddress::where('property_id', $property->id)->first()
            ?: new PropertyAddress;

        $address->property_id = $property->id;
        $address->address = $data['address'];
        $address->latitude = $data['latitude'];
        $address->longitude = $data['longitude'];
        $address->province_id = $data['province'] ?? $data['province_id'] ?? null;
        $address->district_id = $data['district'] ?? $data['district_id'] ?? null;
        $address->municipality_id = $data['municipal'] ?? $data['municipality_id'] ?? null;
        $address->save();
    }

    protected function saveGalleryImages(Property $property, array $galleryImages): void
    {
        foreach ($galleryImages as $image) {
            if (! $image) {
                continue;
            }

            $gallery = new PropertyGallery;
            $gallery->property_id = $property->id;
            $gallery->image = ImageService::saveImage($image);
            $gallery->save();
        }
    }

    protected function markPendingVerification(Property $property): void
    {
        $property->verify_status = PropertyVerificationStatus::Pending->value;
        $property->save();

        $this->notifications->notifyAdminsOfPropertyVerification($property);
    }

    /**
     * @return array{0: mixed, 1: mixed}
     */
    protected function splitPropertyType(string $propertyType): array
    {
        $parts = explode(',', $propertyType);

        return [$parts[0] ?? null, $parts[1] ?? null];
    }

    protected function encodeAdditionalFeatures($features): ?string
    {
        $filtered = array_values(array_filter((array) $features));

        return empty($filtered) ? null : json_encode($filtered);
    }

    /* ---------------------------------------------------------------------
     | Helpers
     | -------------------------------------------------------------------*/

    public function canManageProperty(Property $property, User $user): bool
    {
        $information = $property->information;

        return $information
            && $information->exists
            && ((int) $information->user_id === (int) $user->id
                || (int) $information->manager_id === (int) $user->id);
    }

    protected function fillFloor(PropertyFloorPlan $floor, array $data): void
    {
        $floor->floor_title = $data['floor_title'];
        $floor->floor_description = $data['floor_description'];
        $floor->floor_price = $data['floor_price'];
        $floor->floor_price_postfix = $data['floor_price_postfix'] ?? null;
        $floor->floor_area_size = $data['floor_area_size'];
        $floor->floor_area_size_postfix = $data['floor_area_size_postfix'];
        $floor->floor_bedrooms = $data['floor_bedrooms'];
        $floor->floor_bathrooms = $data['floor_bathrooms'];
    }

    protected function imagesDirectory(): string
    {
        $directory = public_path('common/images/');
        File::ensureDirectoryExists($directory);

        return $directory;
    }

    protected function decodeBase64(string $base64): string
    {
        $parts = explode(',', $base64);

        return base64_decode(end($parts));
    }
}
