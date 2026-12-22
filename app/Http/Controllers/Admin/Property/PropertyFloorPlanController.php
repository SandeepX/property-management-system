<?php

namespace App\Http\Controllers\Admin\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Property\StoreFloorRequest;
use App\Http\Requests\Admin\Property\UpdateFloorRequest;
use App\Models\Property;
use App\Models\PropertyFloorPlan;
use App\Services\PropertyService;
use Illuminate\Http\Request;
use Session;

class PropertyFloorPlanController extends Controller
{
    public function __construct(protected PropertyService $properties) {}

    public function index($propertyId)
    {
        $property = Property::findOrFail($propertyId);

        return redirect()->route('property.edit', $property->id)->with('tabName', 'floor_plan');
    }

    public function create()
    {
        return redirect('/admin');
    }

    public function store(StoreFloorRequest $request, $propertyId)
    {
        $property = Property::findOrFail($propertyId);

        $this->properties->storeAdminFloor($property, $request->validated(), $request->file('floor_image'));

        Session::flash('success', 'New Floor Has Been Added!');

        return redirect()->back()->with('tabName', 'floor_plan');
    }

    public function show($id)
    {
        return redirect('/admin');
    }

    public function edit(Request $request, $propertyId, $id)
    {
        $property = Property::findOrFail($propertyId);
        $floor = PropertyFloorPlan::where('property_id', $property->id)->where('id', $id)->firstOrFail();

        if ($request->ajax()) {
            return view('admin.pages.property.property.floor.floor-edit-ajax', compact('floor', 'property'))->render();
        }
    }

    public function update(UpdateFloorRequest $request, $propertyId, $id)
    {
        $property = Property::findOrFail($propertyId);
        $floor = PropertyFloorPlan::where('property_id', $property->id)->where('id', $id)->firstOrFail();

        $this->properties->updateAdminFloor($property, $floor, $request->validated(), $request->file('floor_image'));

        Session::flash('success', 'Floor Has Been Updated!');

        return redirect()->back()->with('tabName', 'floor_plan');
    }

    public function destroy($propertyId, $id)
    {
        $property = Property::findOrFail($propertyId);

        $this->properties->deleteWebFloor($property, $id);

        Session::flash('success', 'Floor Has Been Deleted!');

        return redirect()->route('property.edit', $property->id)->with('tabName', 'floor_plan');
    }
}
