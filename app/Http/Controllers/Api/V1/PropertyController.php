<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\FilterPropertyRequest;
use App\Http\Requests\Api\V1\PropertyRequestDetailsRequest;
use App\Http\Requests\Api\V1\RatePropertyRequest;
use App\Http\Requests\Api\V1\StoreFloorRequest;
use App\Http\Requests\Api\V1\StorePropertyRequest;
use App\Http\Requests\Api\V1\UpdateFloorRequest;
use App\Http\Requests\Api\V1\UpdatePropertyInformationRequest;
use App\Http\Requests\Api\V1\UpdatePropertyRequest;
use App\Http\Requests\Api\V1\UploadPropertyDocumentsRequest;
use App\Services\PropertyService;

class PropertyController extends Controller
{
    public function __construct(private readonly PropertyService $propertyService) {}

    public function getDashboardProperties()
    {
        return $this->propertyService->getDashboardProperties();
    }

    public function getPropertyDetail($property_id)
    {
        return $this->propertyService->getPropertyDetail($property_id, request()->bearerToken());
    }

    public function getAllProperties()
    {
        return $this->propertyService->getAllProperties(request()->bearerToken());
    }

    public function filterProperty(FilterPropertyRequest $request)
    {
        return $this->propertyService->filterProperties($request->validated());
    }

    public function postProperty(StorePropertyRequest $request)
    {
        return $this->propertyService->saveApiProperty($request->validated(), false);
    }

    public function updateProperty(UpdatePropertyRequest $request)
    {
        return $this->propertyService->saveApiProperty($request->validated(), true);
    }

    public function getUserRating($property_id)
    {
        return $this->propertyService->getUserRating($property_id, auth()->user());
    }

    public function rateProperty(RatePropertyRequest $request)
    {
        return $this->propertyService->rateProperty($request->validated(), auth()->user());
    }

    public function deleteGalleryImage($image_id)
    {
        return $this->propertyService->deleteGalleryImage($image_id);
    }

    public function getPropertyDetails()
    {
        return $this->propertyService->getPropertyDetails();
    }

    public function updatePropertyInformation(UpdatePropertyInformationRequest $request)
    {
        return $this->propertyService->updatePropertyInformation($request->validated(), auth()->user());
    }

    public function getFloor($property_id, $floor_id)
    {
        return $this->propertyService->getFloor($property_id, $floor_id);
    }

    public function addNewFloor(StoreFloorRequest $request)
    {
        return $this->propertyService->addNewFloor($request->validated(), auth()->user());
    }

    public function deleteFloor($property_id, $floor_id)
    {
        return $this->propertyService->deleteFloor($property_id, $floor_id);
    }

    public function updateFloor(UpdateFloorRequest $request)
    {
        return $this->propertyService->updateFloor($request->validated(), auth()->user());
    }

    public function requestPropertyDetails(PropertyRequestDetailsRequest $request)
    {
        return $this->propertyService->requestPropertyDetails($request->validated());
    }

    public function getPropertyRequests($property_id)
    {
        return $this->propertyService->getPropertyRequests($property_id);
    }

    public function uploadPropertyDocuments(UploadPropertyDocumentsRequest $request)
    {
        return $this->propertyService->uploadPropertyDocuments($request->validated());
    }

    public function getPropertyDocuments($property_id)
    {
        return $this->propertyService->getPropertyDocuments($property_id);
    }
}
