<?php

namespace App\Http\Controllers\Frontend\Property;

use App\Models\District;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\Property\StorePropertyRequest;
use App\Http\Requests\Frontend\Property\UpdatePropertyRequest;
use App\Models\Municipal;
use App\Models\Property;
use App\Models\PropertyAddress;
use App\Models\PropertyCategory;
use App\Models\PropertyDocument;
use App\Models\PropertyFeature;
use App\Models\PropertyFloorPlan;
use App\Models\PropertyGallery;
use App\Models\PropertyMoreInformation;
use App\Models\PropertyStatus;
use App\Models\Province;
use App\Services\PropertyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;

class PropertyController extends Controller
{
    public function __construct(protected PropertyService $properties) {}

    public function deleteFeaturedImage(Request $request, $id)
    {
        if ($request->ajax()) {
            $property = Property::findOrFail($id);
            $this->properties->removeFeaturedImage($property);
        }
    }

    public function deleteImages(Request $request, $id)
    {
        if ($request->ajax()) {
            $this->properties->deleteGalleryImageById($id);
        }
    }

    public function index()
    {
        $properties = $this->properties->userProperties(Auth::user());

        return view('frontend.pages.property.index', compact('properties'));
    }

    public function createProperty()
    {
        $propertyCategories = PropertyCategory::with([
            'propertySubCategories' => function ($query) {
                $query->where('status', 1);
            },
        ])->where('status', 1)->latest()->get();

        $propertyStatus = PropertyStatus::latest()->get();
        $propertyFeatures = PropertyFeature::latest()->get();
        $user = Auth::user();
        $oldFields = [];
        $provinces = Province::get();
        $districts = District::get();
        $municipals = Municipal::get();
        $areaPostfix = ['Sq Ft', 'Aana', 'Ropani', 'Dhur', 'Kattha', 'Bigha'];

        return view('frontend.pages.property.create', compact(
            'propertyCategories',
            'propertyStatus',
            'propertyFeatures',
            'user',
            'oldFields',
            'provinces',
            'districts',
            'municipals',
            'areaPostfix'
        ));
    }

    public function storeProperty(StorePropertyRequest $request)
    {
        $this->properties->storeWebProperty(
            $request->validated(),
            Auth::user(),
            $request->file('featured_image'),
            (array) $request->file('gallery_images', [])
        );

        Session::flash('success', 'New Property Has Been Added!');

        return redirect()->route('user.property.index');
    }

    public function editProperty($slug)
    {
        $property = Property::where('slug', $slug)->firstOrFail();

        if (! $this->properties->canManageProperty($property, Auth::user())) {
            return redirect()->route('fe.home');
        }

        $featuresOfProperty = $property->propertyFeatures->pluck('id')->all();
        $additionalFeatures = json_decode($property->additional_features);
        $propertyAddress = PropertyAddress::where('property_id', $property->id)->first();
        $propertyDistricts = $propertyAddress
            ? District::where('province_id', $propertyAddress->province_id)->get()
            : collect();
        $propertyMunicipals = $propertyAddress
            ? Municipal::where('district_id', $propertyAddress->district_id)->get()
            : collect();
        $propertyImages = PropertyGallery::where('property_id', $property->id)->latest()->get();

        $propertyCategories = PropertyCategory::with([
            'propertySubCategories' => function ($query) {
                $query->where('status', 1);
            },
        ])->where('status', 1)->latest()->get();

        $propertyStatus = PropertyStatus::latest()->get();
        $propertyFeatures = PropertyFeature::latest()->get();
        $oldFields = [];
        $propertyFloors = PropertyFloorPlan::where('property_id', $property->id)->latest()->get();
        $user = Auth::user();
        $propertyInfo = PropertyMoreInformation::where('property_id', $property->id)->first();
        $propertyDocument = PropertyDocument::where('property_id', $property->id)->first();
        $provinces = Province::get();
        $districts = District::get();
        $municipals = Municipal::get();
        $areaPostfix = array_values(array_unique(array_merge(
            $property->area_size_postfix ? [$property->area_size_postfix] : [],
            ['Sq Ft', 'Aana', 'Ropani', 'Dhur', 'Kattha', 'Bigha']
        )));

        return view('frontend.pages.property.edit', compact(
            'property',
            'featuresOfProperty',
            'additionalFeatures',
            'propertyAddress',
            'propertyDistricts',
            'propertyMunicipals',
            'propertyImages',
            'propertyCategories',
            'propertyStatus',
            'propertyFeatures',
            'propertyFloors',
            'user',
            'propertyInfo',
            'propertyDocument',
            'oldFields',
            'provinces',
            'districts',
            'municipals',
            'areaPostfix'
        ));
    }

    public function updateProperty(UpdatePropertyRequest $request, $slug)
    {
        $property = Property::where('slug', $slug)->firstOrFail();

        if (! $this->properties->canManageProperty($property, Auth::user())) {
            return redirect()->route('fe.home');
        }

        $property = $this->properties->updateWebProperty(
            $property,
            $request->validated(),
            $request->file('featured_image'),
            (array) $request->file('gallery_images', [])
        );

        Session::flash('success', 'Property Has Been Updated!');

        return redirect()->route('user.property.edit', $property->slug)->with('tabName', 'general-id');
    }

    public function deleteProperty($propertySlug)
    {
        $property = Property::where('slug', $propertySlug)->firstOrFail();

        if (! $this->properties->canManageProperty($property, Auth::user())) {
            return redirect()->route('fe.home');
        }

        $this->properties->deleteWebProperty($property);

        Session::flash('success', 'Property Has Been deleted!');

        return redirect()->route('user.property.index');
    }
}
