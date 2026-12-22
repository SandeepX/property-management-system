<?php

namespace App\Http\Controllers\Admin\Property;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Services\PropertyVerificationService;
use Session;

class PropertyVerificationRequestController extends Controller
{
    public function __construct(protected PropertyVerificationService $verification) {}

    public function getAllVerificationRequests()
    {
        $properties = Property::with([
            'category' => function ($query) {
                $query->where('status', 1);
            },
            'subCategory' => function ($query) {
                $query->where('status', 1);
            },
            'address',
        ])->pendingVerification()->orderBy('updated_at', 'desc')->get();

        return view('admin.pages.requests.verification.index', compact('properties'));
    }

    public function verifyProperty($id)
    {
        $property = Property::findOrFail($id);

        $this->verification->toggleVerification($property);

        Session::flash('success', 'Property Has Been Verified!');

        return redirect()->back();
    }

    public function getAllFeaturedRequests()
    {
        $properties = Property::with([
            'category' => function ($query) {
                $query->where('status', 1);
            },
            'subCategory' => function ($query) {
                $query->where('status', 1);
            },
            'address',
        ])->pendingFeature()->orderBy('updated_at', 'desc')->get();

        return view('admin.pages.requests.featured.index', compact('properties'));
    }

    public function markPropertyFeatured($id)
    {
        $property = Property::findOrFail($id);

        $this->verification->markFeatured($property);

        Session::flash('success', 'Property Has Been Featured!');

        return redirect()->back();
    }
}
