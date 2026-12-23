<?php

namespace App\Http\Middleware;

use Closure;

use Auth;

class isOnlyUser
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {

            $userRole = Auth::user()->getRoleNames();


            if ($userRole->contains('User') ){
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
