<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\Auth\LoginRequest;
use App\Services\AuthService;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/';

    public function __construct(protected AuthService $auth)
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('frontend.auth.login');
    }

    public function login(LoginRequest $request)
    {
        if ($this->auth->attemptWebLogin($request->validated(), $request->boolean('remember'))) {
            return redirect()->intended(route('fe.home'));
        }

        return $this->sendFailedLoginResponse($request);
    }

    public function logout()
    {
        $this->auth->logoutWeb();

        return redirect()->route('fe.getLoginForm');
    }
}
