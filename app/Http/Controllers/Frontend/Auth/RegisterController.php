<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Models\District;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\Auth\RegisterRequest;
use App\Models\Municipal;
use App\Models\Province;
use App\Services\AuthService;
use App\Models\TermCondition;
use Session;

class RegisterController extends Controller
{
    public function __construct(protected AuthService $auth)
    {
        $this->middleware('guest');
    }

    public function showRegistrationForm()
    {
        $provinces = Province::get();
        $districts = District::get();
        $municipals = Municipal::get();
        $termsAndConditions = TermCondition::where('status', 1)->get();

        return view('frontend/auth/register', compact(
            'provinces',
            'districts',
            'municipals',
            'termsAndConditions'
        ));
    }

    public function registerUser(RegisterRequest $request)
    {
        $this->auth->registerFrontend($request->validated());

        Session::flash('success', 'A Verification Email Has Been Sent To Your E-Mail Address. Please Verify To Login.');

        return redirect()->route('fe.getLoginForm');
    }

    public function confirmRegister($userId, $token)
    {
        $this->auth->confirmRegistration($userId, $token);

        Session::flash('success', 'Thank you! For Registering<br>Please Login To Continue');

        return redirect()->route('fe.getLoginForm');
    }
}
