<?php

namespace App\Http\Controllers\Frontend\Property;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Services\PropertyVerificationService;
use Illuminate\Support\Facades\Auth;
use Session;

class PropertyVerificationRequestController extends Controller
{
    public function __construct(protected PropertyVerificationService $verification) {}

    public function requestVerification($propertySlug)
    {
        $property = Property::where('slug', $propertySlug)->firstOrFail();
        $result = $this->verification->requestVerification($property, Auth::user());

        Session::flash(
            $result['ok'] ? 'success' : 'danger',
            $result['ok'] ? 'Verification Request Sent' : $result['message']
        );

        return redirect()->back();
    }

    public function requestFeaturing($propertySlug)
    {
        $property = Property::where('slug', $propertySlug)->firstOrFail();
        $result = $this->verification->requestFeaturing($property, Auth::user());

        Session::flash(
            $result['ok'] ? 'success' : 'danger',
            $result['ok'] ? 'Featured Request Sent' : $result['message']
        );

        return redirect()->back();
    }
}
