<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\RegistersUsers;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/admin';

    public function __construct(protected AuthService $auth)
    {
        $this->middleware('auth');
    }

    public function showRegistrationForm()
    {
        return redirect()->route('users.create');
    }

    public function register(RegisterRequest $request)
    {
        $user = $this->auth->registerAdminUser($request->validated());

        event(new Registered($user));

        return $this->registered($request, $user)
            ?: redirect($this->redirectPath());
    }
}
