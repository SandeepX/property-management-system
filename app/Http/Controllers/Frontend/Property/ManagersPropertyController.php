<?php

namespace App\Http\Controllers\Frontend\Property;

use App\Http\Controllers\Controller;
use App\Services\PropertyService;
use Illuminate\Support\Facades\Auth;

class ManagersPropertyController extends Controller
{
    public function __construct(protected PropertyService $properties) {}

    public function managedProperties()
    {
        $managedProperties = $this->properties->managedPropertiesFor(Auth::user());
        $title = 'My Managed Properties';

        return view('frontend.pages.view-property.managed-property.index', compact('title', 'managedProperties'))
            ->with('properties', $managedProperties);
    }
}
