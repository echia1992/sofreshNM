<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SubAdminAssignToStore
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (is_null(auth()->user()->store)) {
            return response()->json([
                'success' => false,
                'message' => 'You have not been assigned to a store yet',
                'data' => [],
            ]);
        }

        return $next($request);
    }
}
