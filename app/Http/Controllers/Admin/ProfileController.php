<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePasswordRequest;
use App\Http\Requests\Admin\UpdateProfileRequest;
use App\Services\UserService;
use Auth;
use Illuminate\Http\Request;
use Session;
use Spatie\Permission\Models\Role;

class ProfileController extends Controller
{
    public function __construct(protected UserService $users) {}

    public function editProfile()
    {
        $user = Auth::user();
        $roles = Role::latest()->get();

        return view('admin.pages.profile.edit-profile', compact('user', 'roles'));
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = Auth::user();

        $this->users->updateAdminProfile($user, $request->validated(), $request->file('user_image'));

        Session::flash('success', 'Your Profile Was Updated!');

        return redirect()->back();
    }

    public function changePassword()
    {
        $user = Auth::user();

        return view('admin.pages.profile.change-password', compact('user'));
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        $user = Auth::user();

        if ($this->users->verifyCurrentPassword($user, $request->input('current_password'))) {
            $this->users->setPassword($user, $request->input('password'));

            Session::flash('success', 'Your Password was Updated! Please login again');
            Auth::guard()->logout();

            return redirect('/login');
        }

        Session::flash('danger', 'The Current Password did not match!');

        return redirect()->back();
    }

    public function checkPasswordByAjax(Request $request, $password = null)
    {
        if ($request->ajax()) {
            return $this->users->verifyCurrentPassword(Auth::user(), (string) $password) ? 1 : 0;
        }

        return 0;
    }
}
