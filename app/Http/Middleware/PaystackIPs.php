<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaystackIPs
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    const ips = ["52.31.139.75", "52.49.173.169", "52.214.14.220"];

    public function handle(Request $request, Closure $next)
    {
        Log::info($request->ip());
        abort_if(!in_array($request->ip(), self::ips), 403, "Unrecognised request");
        return $next($request);
    }
}
