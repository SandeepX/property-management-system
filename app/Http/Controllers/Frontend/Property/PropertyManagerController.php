<?php

namespace App\Http\Controllers\Frontend\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\Property\ManagerRequestRequest;
use App\Http\Requests\Frontend\Property\UpdateManagerRequest;
use App\Models\Property;
use App\Models\PropertyMoreInformation;
use App\Services\ManagerRequestService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;

class PropertyManagerController extends Controller
{
    public function __construct(protected ManagerRequestService $managers) {}

    public function listManagers()
    {
        $userPropertiesWithOutManager = Property::ownedBy(Auth::id())
            ->withoutManager()
            ->verified()
            ->latest()
            ->get();

        $userPropertiesWithManager = Property::ownedBy(Auth::id())
            ->hasManager()
            ->latest()
            ->paginate(10);

        $managers = User::role('Manager')->latest()->get();

        return view('frontend.pages.property.managers.managers', compact(
            'userPropertiesWithOutManager',
            'managers',
            'userPropertiesWithManager'
        ));
    }

    public function requestManager(ManagerRequestRequest $request)
    {
        $property = Property::where('status', 1)
            ->whereKey($request->property)
            ->ownedBy(Auth::id())
            ->firstOrFail();

        $result = $this->managers->requestManagerForWeb($property, Auth::user(), $request->manager);

        Session::flash($result['ok'] ? 'success' : 'danger', $result['message']);

        return redirect()->back();
    }

    public function editManager(Request $request, $propertySlug)
    {
        $property = Property::where('status', 1)
            ->where('slug', $propertySlug)
            ->ownedBy(Auth::id())
            ->firstOrFail();

        $propertyInfo = PropertyMoreInformation::where('property_id', $property->id)->firstOrFail();

        $userPropertiesWithOutManager = Property::ownedBy(Auth::id())
            ->withoutManager()
            ->latest()
            ->get();

        $manager = User::role('Manager')->whereKey($propertyInfo->manager_id)->first();

        if ($request->ajax()) {
            return view('frontend.pages.property.managers.edit', compact(
                'property',
                'manager',
                'propertyInfo',
                'userPropertiesWithOutManager'
            ))->render();
        }

        return view('frontend.pages.property.managers.edit', compact(
            'property',
            'manager',
            'propertyInfo',
            'userPropertiesWithOutManager'
        ));
    }

    public function updateManager(UpdateManagerRequest $request, $propertySlug)
    {
        $property = Property::where('status', 1)
            ->where('slug', $propertySlug)
            ->ownedBy(Auth::id())
            ->firstOrFail();

        $result = $this->managers->updateManagerForWeb($property, Auth::user(), $request->manager);

        if (! $result['ok']) {
            Session::flash('danger', $result['message']);

            return redirect()->back();
        }

        Session::flash('success', $result['message']);

        return redirect()->back()->with('tabName', 'manager_nav');
    }

    public function deleteManager($propertySlug)
    {
        $property = Property::where('status', 1)
            ->where('slug', $propertySlug)
            ->ownedBy(Auth::id())
            ->firstOrFail();

        $result = $this->managers->deleteManagerForWeb($property, Auth::user());

        Session::flash($result['ok'] ? 'success' : 'danger', $result['ok'] ? 'Manager Has Been Requested To Remove' : $result['message']);

        return redirect()->back();
    }
}
