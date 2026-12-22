<?php

namespace App\Http\Controllers\Frontend\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\Property\UpdatePropertyInformationRequest;
use App\Models\Property;
use App\Services\PropertyService;
use Illuminate\Support\Facades\Auth;
use Session;

class PropertyInformationController extends Controller
{
    public function __construct(protected PropertyService $properties) {}

    public function updatePropertyInformation(UpdatePropertyInformationRequest $request, $propertyId)
    {
        $property = Property::findOrFail($propertyId);

        $this->properties->updateFrontendPropertyInformation(
            $property,
            $request->validated(),
            Auth::user()
        );

        Session::flash('success', 'Property Information Has Been Updated!');

        return redirect()->back()->with('tabName', 'more-info-id');
    }
}
