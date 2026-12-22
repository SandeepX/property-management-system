<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Support\Facades\Auth;
use Session;

class RequestToBeManagerController extends Controller
{
    public function __construct(protected UserService $users) {}

    public function sendRequest()
    {
        $user = Auth::user();

        if (! $this->users->requestToBeManager($user)) {
            Session::flash('success', 'You already are a manager.');

            return redirect()->back();
        }

        Session::flash('success', 'Manager Request Has Been Sent.');

        return redirect()->back();
    }
}
