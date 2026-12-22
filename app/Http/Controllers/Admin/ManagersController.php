<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use App\Models\User;
use Session;

class ManagersController extends Controller
{
    public function __construct(protected UserService $users) {}

    public function getAllManagerRequests()
    {
        $users = User::role('User')
            ->pendingManagerRequests()
            ->latest()
            ->get();

        return view('admin.pages.users.requests.manager', compact('users'));
    }

    public function assignManager($userId)
    {
        $user = User::findOrFail($userId);
        $result = $this->users->assignManager($user);

        Session::flash($result['ok'] ? 'success' : 'danger', $result['message']);

        return redirect()->back();
    }
}
