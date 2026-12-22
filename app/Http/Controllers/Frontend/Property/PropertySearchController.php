<?php

namespace App\Http\Controllers\Frontend\Property;

use App\Http\Controllers\Controller;
use App\Models\PropertyFeature;
use App\Models\PropertyStatus;
use App\Models\PropertySubCategory;
use App\Services\PropertyService;
use Illuminate\Http\Request;

class PropertySearchController extends Controller
{
    public function __construct(protected PropertyService $properties) {}

    public function redirectSearch()
    {
        return redirect()->route('fe.home');
    }

    public function searchAtHome(Request $request)
    {
        $feProperties = $this->properties->homeSearch([
            'municipal' => $request->municipal,
            'property_type' => $request->property_type,
            'min_price' => $request->min_price,
            'max_price' => $request->max_price,
        ]);

        $title = 'Search Property';

        return view('frontend.pages.view-property.search-property', compact('feProperties', 'title'));
    }

    public function searchAtNav(Request $request)
    {
        $keyword = $request->input('search');

        if (empty($keyword)) {
            return redirect()->back();
        }

        $feProperties = $this->properties->navSearch($keyword, $request->municipal);

        $title = 'Search Property';

        return view('frontend.pages.view-property.search-property', compact('feProperties', 'title'));
    }

    public function advanceSearch(Request $request)
    {
        $features = ! empty($request->features)
            ? array_filter((array) $request->features)
            : [];

        $propertyStatuses = PropertyStatus::all();
        $propertyTypes = PropertySubCategory::where('status', 1)->get();
        $propertyFeatures = PropertyFeature::latest()->get();

        $feProperties = $this->properties->advanceSearch([
            'features' => $features,
            'municipal' => $request->municipal,
            'sale_status' => $request->sale_status,
            'property_type' => $request->property_type,
            'bedrooms' => $request->bedrooms,
            'bathrooms' => $request->bathrooms,
            'min_price' => $request->min_price,
            'max_price' => $request->max_price,
            'min_area' => $request->min_area,
            'max_area' => $request->max_area,
            'sort_by' => $request->sort_by,
        ]);

        $title = 'Advance Search Property';

        if ($request->ajax()) {
            return view('frontend.pages.view-property.includes-properties', compact(
                'feProperties',
                'title',
                'propertyStatuses',
                'propertyTypes',
                'propertyFeatures'
            ))->render();
        }

        return view('frontend.pages.view-property.index', compact(
            'feProperties',
            'title',
            'propertyStatuses',
            'propertyTypes',
            'propertyFeatures'
        ));
    }
}
