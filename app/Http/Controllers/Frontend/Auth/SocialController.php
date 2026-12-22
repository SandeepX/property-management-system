<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class SocialController extends Controller
{
    public function __construct(protected AuthService $auth) {}

    public function handleRedirect($provider)
    {
        $provider = strtolower($provider);

        return Socialite::driver($provider)->redirect();
    }

    public function handleCallback($provider)
    {
        $provider = strtolower($provider);

        try {
            $getInfo = Socialite::driver($provider)->user();
        } catch (InvalidStateException $e) {
            $getInfo = Socialite::driver($provider)->stateless()->user();
        }

        $user = $this->createUser($getInfo, $provider);
        auth()->login($user);

        return redirect()->route('fe.home');
    }

    /**
     * Kept as a public wrapper for backwards compatibility.
     */
    public function createUser($getInfo, $provider)
    {
        return $this->auth->findOrCreateSocialUser($getInfo, $provider);
    }
}
