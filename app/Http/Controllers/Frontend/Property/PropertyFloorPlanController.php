<?php

namespace App\Http\Controllers\Frontend\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\Property\FloorPlanRequest;
use App\Models\Property;
use App\Models\PropertyFloorPlan;
use App\Services\PropertyService;
use Illuminate\Http\Request;
use Session;

class PropertyFloorPlanController extends Controller
{
    public function __construct(protected PropertyService $properties) {}

    public function storeFloor(FloorPlanRequest $request, $propertyId)
    {
        $property = Property::findOrFail($propertyId);

        $this->properties->storeWebFloor(
            $property,
            $request->validated(),
            $request->file('floor_image')
        );

        Session::flash('success', 'New Floor Has Been Added!');

        return redirect()->back()->with('tabName', 'floor-plan-id');
    }

    public function editFloor(Request $request, $propertyId, $floorId)
    {
        $property = Property::findOrFail($propertyId);
        $floor = PropertyFloorPlan::where('property_id', $property->id)
            ->where('id', $floorId)
            ->firstOrFail();

        if ($request->ajax()) {
            return view('frontend.pages.property.floor.floor-edit-ajax', compact('floor', 'property'))->render();
        }
    }

    public function updateFloor(FloorPlanRequest $request, $propertyId, $floorId)
    {
        $property = Property::findOrFail($propertyId);
        $floor = PropertyFloorPlan::where('property_id', $property->id)
            ->where('id', $floorId)
            ->firstOrFail();

        $this->properties->updateWebFloor(
            $property,
            $floor,
            $request->validated(),
            $request->file('floor_image')
        );

        Session::flash('success', 'Floor Has Been Updated!');

        return redirect()->back()->with('tabName', 'floor-plan-id');
    }

    public function deleteFloor($propertyId, $floorId)
    {
        $property = Property::findOrFail($propertyId);

        $this->properties->deleteWebFloor($property, $floorId);

        Session::flash('success', 'Floor Has Been Deleted!');

        return redirect()->route('user.property.edit', $property->slug)->with('tabName', 'floor-plan-id');
    }
}
