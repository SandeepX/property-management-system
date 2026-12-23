<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class isOnlyManager
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {

            $userRole = Auth::user()->getRoleNames();


            if ($userRole->contains('Manager') ){
                return $next($request);

            }
            else{
                abort(403, 'You Don\'t Have Right Permissions.');
            }

        }
        else{
            return redirect()->route('fe.login');
        }
    }
}
