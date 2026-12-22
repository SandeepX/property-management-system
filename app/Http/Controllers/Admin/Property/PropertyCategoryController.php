<?php

namespace App\Http\Controllers\Admin\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Property\StorePropertyCategoryRequest;
use App\Http\Requests\Admin\Property\UpdatePropertyCategoryRequest;
use App\Models\PropertyCategory;
use App\Services\PropertyTaxonomyService;
use Session;

class PropertyCategoryController extends Controller
{
    public function __construct(protected PropertyTaxonomyService $taxonomy) {}

    public function index()
    {
        $propertyCategories = PropertyCategory::latest()->get();

        return view('admin.pages.property.category.index', compact('propertyCategories'));
    }

    public function create()
    {
        return redirect()->route('categories.index');
    }

    public function store(StorePropertyCategoryRequest $request)
    {
        try {
            $this->taxonomy->storeCategory($request->validated(), $request->has('status'));
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        Session::flash('success', 'New Parent Property Type Was Added!');

        return redirect()->back();
    }

    public function show($id)
    {
        return redirect()->route('categories.index');
    }

    public function edit($id)
    {
        $propertyCategory = PropertyCategory::findOrFail($id);

        return view('admin.pages.property.category.edit', compact('propertyCategory'));
    }

    public function update(UpdatePropertyCategoryRequest $request, $id)
    {
        $propertyCategory = PropertyCategory::findOrFail($id);

        try {
            $this->taxonomy->updateCategory($propertyCategory, $request->validated(), $request->has('status'));
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        Session::flash('success', 'Property Type Was Updated!');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $propertyCategory = PropertyCategory::findOrFail($id);
        $this->taxonomy->deleteCategory($propertyCategory);

        Session::flash('success', 'Property Type Was Deleted!');

        return redirect()->route('categories.index');
    }
}
