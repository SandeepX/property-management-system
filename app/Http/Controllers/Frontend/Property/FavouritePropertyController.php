<?php

namespace App\Http\Controllers\Frontend\Property;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;

class FavouritePropertyController extends Controller
{
    public function __construct(protected UserService $users) {}

    public function getAllFavProperties()
    {
        $favProperties = $this->users->favouritePropertiesPaginated(Auth::user());

        return view('frontend.pages.property.favourites.index', compact('favProperties'));
    }

    public function removeFavProperty($propertySlug)
    {
        $property = Property::verified()->where('slug', $propertySlug)->firstOrFail();
        $removed = $this->users->removeFavouriteWeb($property, Auth::user());

        Session::flash(
            'success',
            $removed ? 'Property has been removed as favourite!' : 'What exactly you want to do?'
        );

        return redirect()->back();
    }

    public function toggleFavourite(Request $request, $propertySlug)
    {
        $property = Property::verified()->where('slug', $propertySlug)->firstOrFail();

        if (! Auth::check()) {
            return redirect()->back();
        }

        if ($request->ajax()) {
            $liked = $this->users->toggleFavouriteWeb($property, Auth::user());

            if (! $liked) {
                return " <div class='alert alert-success'>
                        Property has been removed as favourite!
                        <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"Close\">
                            <span aria-hidden=\"true\">&times;</span>
                        </button>
                     </div>";
            }

            return " <div class='alert alert-success'>
                        Property has been added as favourite!
                        <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"Close\">
                            <span aria-hidden=\"true\">&times;</span>
                        </button>
                     </div>";
        }
    }
}
