<?php

namespace App\Http\Controllers\Admin\Property;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Services\PropertyVerificationService;

class PropertyListingController extends Controller
{
    public function __construct(protected PropertyVerificationService $verification) {}

    public function getVerifiedProperties()
    {
        $properties = Property::with(['category', 'subCategory', 'address'])->verified()->latest()->get();
        $title = 'Verified';

        return view('admin.pages.property.listing.listing', compact('properties', 'title'));
    }

    public function getUnverifiedProperties()
    {
        $properties = Property::with(['category', 'subCategory', 'address'])->unverified()->latest()->get();
        $title = 'Unverified';

        return view('admin.pages.property.listing.listing', compact('properties', 'title'));
    }

    public function getFeaturedProperties()
    {
        $properties = Property::with(['category', 'subCategory', 'address'])->featured()->latest()->get();
        $title = 'Featured';

        return view('admin.pages.property.listing.listing', compact('properties', 'title'));
    }

    public function toggleFeature($id)
    {
        $property = Property::findOrFail($id);

        $this->verification->toggleFeatured($property);

        return redirect()->back();
    }
}
