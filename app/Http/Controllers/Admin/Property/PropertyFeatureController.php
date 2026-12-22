<?php

namespace App\Http\Controllers\Admin\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Property\StorePropertyFeatureRequest;
use App\Http\Requests\Admin\Property\UpdatePropertyFeatureRequest;
use App\Models\PropertyFeature;
use App\Services\PropertyTaxonomyService;
use Session;

class PropertyFeatureController extends Controller
{
    public function __construct(protected PropertyTaxonomyService $taxonomy) {}

    public function index()
    {
        $propertyFeatures = PropertyFeature::latest()->get();

        return view('admin.pages.property.features.index', compact('propertyFeatures'));
    }

    public function create()
    {
        return view('admin.pages.property.features.create');
    }

    public function store(StorePropertyFeatureRequest $request)
    {
        try {
            $this->taxonomy->storeFeature($request->validated());
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        Session::flash('success', 'New Property Feature Was Added!');

        return redirect()->back();
    }

    public function show($id)
    {
        return redirect()->route('features.index');
    }

    public function edit($id)
    {
        $propertyFeature = PropertyFeature::findOrFail($id);

        return view('admin.pages.property.features.edit', compact('propertyFeature'));
    }

    public function update(UpdatePropertyFeatureRequest $request, $id)
    {
        $propertyFeature = PropertyFeature::findOrFail($id);

        try {
            $this->taxonomy->updateFeature($propertyFeature, $request->validated());
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        Session::flash('success', 'Property Feature Was Updated!');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $propertyFeature = PropertyFeature::findOrFail($id);
        $this->taxonomy->deleteFeature($propertyFeature);

        Session::flash('success', 'Property Feature Was Deleted!');

        return redirect()->route('features.index');
    }
}
