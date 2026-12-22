<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoleRequest;
use App\Http\Requests\Admin\UpdateRoleRequest;
use Illuminate\Http\Request;
use Session;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::latest()->get();

        return view('admin.pages.roles.create', compact('roles'));
    }

    public function create()
    {
        return redirect()->route('roles.index');
    }

    public function store(StoreRoleRequest $request)
    {
        $role = new Role;
        $role->name = ucwords(strtolower($request->name));
        $role->description = $request->description;
        $role->guard_name = $role->guard_name ?: 'web';
        $role->save();

        Session::flash('success', 'Role Was Added!');

        return redirect()->route('roles.index');
    }

    public function show($id)
    {
        return redirect()->route('roles.index');
    }

    public function edit(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        if ($request->ajax()) {
            return view('admin.pages.roles.partial.ajax-edit', compact('role'))->render();
        }

        return view('admin.pages.roles.edit', compact('role'));
    }

    public function update(UpdateRoleRequest $request, $id)
    {
        $role = Role::findOrFail($id);
        $role->name = $request->name;
        $role->description = $request->description;
        $role->save();

        Session::flash('success', 'Role Was Updated!');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        Session::flash('success', 'Role Was Deleted!');

        return redirect()->route('roles.index');
    }
}
