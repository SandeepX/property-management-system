<?php

namespace App\Http\Controllers\Admin\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Property\UpdatePropertyInformationRequest;
use App\Models\Property;
use App\Services\PropertyService;
use App\Models\User;
use Session;

class PropertyInformationController extends Controller
{
    public function __construct(protected PropertyService $properties) {}

    public function updatePropertyInformation(UpdatePropertyInformationRequest $request, $propertyId)
    {
        $property = Property::findOrFail($propertyId);
        $user = User::findOrFail($request->user_id);

        $this->properties->updateAdminPropertyInformation($property, $request->validated(), $user);

        Session::flash('success', 'Property Information Has Been Updated!');

        return redirect()->back()->with('tabName', 'more_info');
    }
}
