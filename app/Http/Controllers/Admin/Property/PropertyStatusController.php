<?php

namespace App\Http\Controllers\Admin\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Property\StorePropertyStatusRequest;
use App\Http\Requests\Admin\Property\UpdatePropertyStatusRequest;
use App\Models\PropertyStatus;
use App\Services\PropertyTaxonomyService;
use Session;

class PropertyStatusController extends Controller
{
    public function __construct(protected PropertyTaxonomyService $taxonomy) {}

    public function index()
    {
        $status = PropertyStatus::latest()->get();

        return view('admin.pages.property.status.index', compact('status'));
    }

    public function create()
    {
        return redirect()->route('status.index');
    }

    public function store(StorePropertyStatusRequest $request)
    {
        try {
            $this->taxonomy->storeStatus($request->validated());
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        Session::flash('success', 'New Property Status Was Added!');

        return redirect()->back();
    }

    public function show($id)
    {
        return redirect()->route('status.index');
    }

    public function edit($id)
    {
        $propertyStatus = PropertyStatus::findOrFail($id);

        return view('admin.pages.property.status.edit', compact('propertyStatus'));
    }

    public function update(UpdatePropertyStatusRequest $request, $id)
    {
        $propertyStatus = PropertyStatus::findOrFail($id);

        try {
            $this->taxonomy->updateStatus($propertyStatus, $request->validated());
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }

        Session::flash('success', 'Property Status Was Updated!');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $propertyStatus = PropertyStatus::findOrFail($id);
        $this->taxonomy->deleteStatus($propertyStatus);

        Session::flash('success', 'Property Status Was Deleted!');

        return redirect()->back();
    }
}
