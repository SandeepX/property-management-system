<?php

namespace App\Http\Controllers\Admin\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Property\StorePropertySubCategoryRequest;
use App\Http\Requests\Admin\Property\UpdatePropertySubCategoryRequest;
use App\Models\PropertyCategory;
use App\Models\PropertySubCategory;
use App\Services\PropertyTaxonomyService;
use Session;

class PropertySubCategoryController extends Controller
{
    public function __construct(protected PropertyTaxonomyService $taxonomy) {}

    public function index()
    {
        $propertyCategories = PropertyCategory::where('status', 1)->latest()->get();
        $propertySubCategories = PropertySubCategory::with([
            'propertyCategories' => function ($query) {
                $query->where('status', 1);
            },
        ])->latest()->get();

        return view('admin.pages.property.subcategory.index', compact('propertyCategories', 'propertySubCategories'));
    }

    public function create()
    {
        return redirect()->route('subcategories.index');
    }

    public function store(StorePropertySubCategoryRequest $request)
    {
        try {
            $this->taxonomy->storeSubCategory($request->validated(), $request->has('status'));
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        Session::flash('success', 'New Property Subtype Was Added!');

        return redirect()->back();
    }

    public function show($id)
    {
        return redirect()->route('subcategories.index');
    }

    public function edit($id)
    {
        $propertySubCategory = PropertySubCategory::findOrFail($id);
        $propertyCategories = PropertyCategory::where('status', 1)->latest()->get();

        return view('admin.pages.property.subcategory.edit', compact('propertySubCategory', 'propertyCategories'));
    }

    public function update(UpdatePropertySubCategoryRequest $request, $id)
    {
        $propertySubCategory = PropertySubCategory::findOrFail($id);

        try {
            $this->taxonomy->updateSubCategory($propertySubCategory, $request->validated(), $request->has('status'));
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        Session::flash('success', 'Property Subtype Was Updated!');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $propertySubCategory = PropertySubCategory::findOrFail($id);
        $this->taxonomy->deleteSubCategory($propertySubCategory);

        Session::flash('success', 'Property Subtype was deleted!');

        return redirect()->route('subcategories.index');
    }
}
