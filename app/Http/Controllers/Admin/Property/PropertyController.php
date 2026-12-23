<?php

namespace App\Http\Controllers\Admin\Property;

use App\Models\District;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Property\StorePropertyRequest;
use App\Http\Requests\Admin\Property\UpdatePropertyRequest;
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
use App\Models\User;
use Illuminate\Http\Request;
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
        return view('admin.pages.property.property.index');
    }

    public function create()
    {
        $propertyCategories = PropertyCategory::with([
            'propertySubCategories' => function ($query) {
                $query->where('status', 1);
            },
        ])->where('status', 1)->latest()->get();

        $propertyStatus = PropertyStatus::latest()->get();
        $propertyFeatures = PropertyFeature::latest()->get();
        $users = User::role('User')->latest()->get();
        $oldFields = [];
        $provinces = Province::get();
        $districts = District::get();
        $municipals = Municipal::get();
        $areaPostfix = ['Sq Ft', 'Aana', 'Ropani', 'Dhur', 'Kattha', 'Bigha'];

        return view('admin.pages.property.property.create', compact(
            'propertyCategories',
            'propertyStatus',
            'propertyFeatures',
            'users',
            'oldFields',
            'provinces',
            'districts',
            'municipals'
        ))->with('areaPostfix', $areaPostfix);
    }

    public function store(StorePropertyRequest $request)
    {
        $owner = User::findOrFail($request->user_id);

        $property = $this->properties->storeAdminProperty(
            $request->validated(),
            $owner,
            $request->file('featured_image'),
            (array) $request->file('gallery_images', [])
        );

        Session::flash('success', 'New Property Has Been Added!');

        return redirect()->route('property.edit', $property->id);
    }

    public function savePropertyInformation($request, $property, $user)
    {
        return $this->properties->updateAdminPropertyInformation(
            $property,
            $request instanceof Request ? $request->all() : (array) $request,
            $user
        );
    }

    public function show($id)
    {
        return redirect()->route('property.index');
    }

    public function edit($id)
    {
        $property = Property::findOrFail($id);
        $featuresOfProperty = $property->propertyFeatures->pluck('id')->all();
        $additionalFeatures = json_decode($property->additional_features);
        $propertyAddress = PropertyAddress::where('property_id', $property->id)->first();
        $propertyDistricts = $propertyAddress ? District::where('province_id', $propertyAddress->province_id)->get() : collect();
        $propertyMunicipals = $propertyAddress ? Municipal::where('district_id', $propertyAddress->district_id)->get() : collect();
        $propertyImages = PropertyGallery::where('property_id', $property->id)->latest()->get();

        $propertyCategories = PropertyCategory::with([
            'propertySubCategories' => function ($query) {
                $query->where('status', 1);
            },
        ])->where('status', 1)->latest()->get();

        $propertyStatus = PropertyStatus::latest()->get();
        $propertyFeatures = PropertyFeature::latest()->get();
        $propertyFloors = PropertyFloorPlan::where('property_id', $property->id)->latest()->get();
        $users = User::role('User')->latest()->get();
        $propertyInfo = PropertyMoreInformation::where('property_id', $property->id)->first();
        $propertyDocument = PropertyDocument::where('property_id', $property->id)->first();
        $tabName = '';
        $provinces = Province::get();
        $districts = District::get();
        $municipals = Municipal::get();
        $areaPostfix = array_values(array_unique(array_merge(
            $property->area_size_postfix ? [$property->area_size_postfix] : [],
            ['Sq Ft', 'Aana', 'Ropani', 'Dhur', 'Kattha', 'Bigha']
        )));

        return view('admin.pages.property.property.edit', compact(
            'property',
            'featuresOfProperty',
            'additionalFeatures',
            'propertyAddress',
            'propertyDistricts',
            'propertyMunicipals',
            'propertyCategories',
            'propertyStatus',
            'propertyFeatures',
            'propertyImages',
            'propertyFloors',
            'users',
            'propertyInfo',
            'propertyDocument',
            'tabName',
            'provinces',
            'districts',
            'municipals',
            'areaPostfix'
        ));
    }

    public function update(UpdatePropertyRequest $request, $id)
    {
        $property = Property::findOrFail($id);

        $this->properties->updateAdminProperty(
            $property,
            $request->validated(),
            $request->file('featured_image'),
            (array) $request->file('gallery_images', [])
        );

        Session::flash('success', 'Property Has Been Updated!');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $property = Property::findOrFail($id);
        $this->properties->deleteWebProperty($property);

        Session::flash('success', 'Property Has Been deleted!');

        return redirect()->route('property.index');
    }
}
