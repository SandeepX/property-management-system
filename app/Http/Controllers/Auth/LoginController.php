<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

use Auth;

class LoginController extends Controller
{

    use AuthenticatesUsers;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    protected function redirectTo()
    {
        return auth()->check() && auth()->user()->hasRole('Super Admin')
            ? '/admin'
            : route('fe.home');
    }

    public function showLoginForm()
    {
        return view('auth.new-login');
    }

    public function logout()
    {
        Auth::logout();

        return  redirect('/admin/login');
    }
}
