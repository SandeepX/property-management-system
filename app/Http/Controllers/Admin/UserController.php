<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Services\UserService;
use App\Models\User;
use Illuminate\Http\Request;
use Session;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct(protected UserService $users) {}

    public function deleteImage(Request $request, $id)
    {
        if ($request->ajax()) {
            $user = User::findOrFail($id);
            $this->users->deleteUserImage($user);
        }
    }

    public function index()
    {
        $users = User::latest()->get();

        return view('admin.pages.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::latest()->get();

        return view('admin.pages.users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        $this->users->adminCreateUser($request->validated(), $request->file('user_image'));

        $roleName = Role::findOrFail($request->role)->name;

        Session::flash('success', 'New User of role '.$roleName.' Was Added!');

        return redirect()->back();
    }

    public function show($id)
    {
        return redirect()->route('users.index');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::latest()->get();

        return view('admin.pages.users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, $id)
    {
        $user = User::findOrFail($id);

        $result = $this->users->adminUpdateUser($user, $request->validated(), $request->file('user_image'));

        if (! $result['ok']) {
            Session::flash('danger', $result['message']);

            return redirect()->back();
        }

        Session::flash('success', $result['message']);

        return redirect()->back();
    }

    public function destroy($id)
    {
        //
    }
}
