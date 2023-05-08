<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class Role
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $role)
    {
        $roles = explode("|", $role);
        
        if(Auth::check()) {
            if(in_array(Auth::user()->role, $roles) && Auth::user()->is_active === true) {
                 return $next($request);
            }
            else {
             return Response::unauthorizedResponse();
            }
        }
        return $next($request);
    }
}
