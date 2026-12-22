<?php

namespace App\Http\Controllers\Frontend\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\Property\PropertyReviewRequest;
use App\Models\Property;
use App\Services\PropertyService;
use Illuminate\Support\Facades\Auth;
use Session;

class PropertyReviewController extends Controller
{
    public function __construct(protected PropertyService $properties) {}

    public function storePropertyReview(PropertyReviewRequest $request, $propertyId)
    {
        $property = Property::findOrFail($propertyId);

        $this->properties->storeWebReview($property, $request->validated(), Auth::user());

        Session::flash('success', 'Thank You For Your Comment');

        return redirect()->back();
    }
}
