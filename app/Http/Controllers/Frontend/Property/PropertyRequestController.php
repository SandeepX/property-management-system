<?php

namespace App\Http\Controllers\Frontend\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\Property\PropertyRequestRequest;
use App\Models\Property;
use App\Models\PropertyRequest;
use App\Services\PropertyService;
use Session;

class PropertyRequestController extends Controller
{
    public function __construct(protected PropertyService $properties) {}

    public function requestProperty(PropertyRequestRequest $request, $slug)
    {
        $property = Property::verified()->where('slug', $slug)->firstOrFail();

        $this->properties->createPropertyRequest($property, $request->validated());

        Session::flash('success', 'Request Sent');

        return redirect()->back()->with('request', 'request');
    }

    public function getAllRequests($slug)
    {
        $property = Property::where('slug', $slug)->firstOrFail();
        $propertyRequests = PropertyRequest::where('property_id', $property->id)->paginate(10);

        return view('frontend.pages.property.request.index', compact('property', 'propertyRequests'));
    }

    public function getSingleRequest($propertySlug, $requestId)
    {
        $property = Property::where('slug', $propertySlug)->firstOrFail();
        $propertyRequest = PropertyRequest::where('property_id', $property->id)
            ->where('id', $requestId)
            ->firstOrFail();

        return view('frontend.pages.property.request.single', compact('property', 'propertyRequest'));
    }
}
