<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use Illuminate\Http\Request;

class UserManager
{
    public function handle($request, Closure $next, $role = null)
    {

        if (Auth::check()) {

            $userRole = Auth::user()->getRoleNames();



            if ($userRole->contains('User') || $userRole->contains('Manager') || $userRole->contains('Blogger')) {
                return $next($request);
            } else {
                abort(403, 'You Don\'t Have Right Permissions.');
            }

        } else {
            return redirect()->route('fe.login');
        }

    }
}
