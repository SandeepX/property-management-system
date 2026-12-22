<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\LoginRequest;
use App\Http\Requests\Api\V1\ProviderLoginRequest;
use App\Http\Requests\Api\V1\RegisterUserRequest;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function __construct(private readonly AuthService $authService) {}

    public function login(LoginRequest $request)
    {
        return $this->authService->login($request->validated());
    }

    public function registerUser(RegisterUserRequest $request)
    {
        return $this->authService->registerUser($request->validated());
    }

    public function providerLogin(ProviderLoginRequest $request)
    {
        return $this->authService->providerLogin($request->validated());
    }

    public function logout()
    {
        return $this->authService->logout();
    }
}
