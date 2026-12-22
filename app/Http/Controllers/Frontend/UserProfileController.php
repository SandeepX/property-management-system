<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\UserProfile\UpdateBasicInfoRequest;
use App\Http\Requests\Frontend\UserProfile\UpdateContactRequest;
use App\Http\Requests\Frontend\UserProfile\UpdatePasswordRequest;
use App\Http\Requests\Frontend\UserProfile\UpdateSocialLinksRequest;
use App\Services\UserService;
use Illuminate\Support\Facades\Auth;
use Session;

class UserProfileController extends Controller
{
    public function __construct(protected UserService $users) {}

    public function getProfile()
    {
        $user = Auth::user();

        return view('frontend.pages.users.profile', compact('user'));
    }

    public function updateBasicInfo(UpdateBasicInfoRequest $request)
    {
        $this->users->updateFrontendProfile(
            $request->validated(),
            Auth::user(),
            $request->file('user_image')
        );

        Session::flash('success', 'Your Information Has Been Updated');

        return redirect()->back();
    }

    public function updateContact(UpdateContactRequest $request)
    {
        $this->users->updateContact($request->phone, Auth::user());

        Session::flash('success', 'Your Phone Has Been Updated');

        return redirect()->back();
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        $user = Auth::user();
        $currentPassword = $request->input('current_password');

        if (! $this->users->verifyCurrentPassword($user, $currentPassword)) {
            Session::flash('danger', 'The Current Password did not match!');

            return redirect()->back();
        }

        $this->users->setPassword($user, $request->input('password'));

        Session::flash('success', 'Your Password was Updated! Please login again');
        Auth::guard()->logout();

        return redirect('/login');
    }

    public function udpateSocialLinks(UpdateSocialLinksRequest $request)
    {
        $this->users->updateFrontendSocialLinks($request->validated(), Auth::user());

        Session::flash('success', 'Your Social Links Has Been Updated.');

        return redirect()->back();
    }
}
