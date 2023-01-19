<?php

namespace App\Http\Middleware;

use App\Services\User\CheckOutService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class CheckStoreForProduct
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
        $checkOutService = App::make(CheckOutService::class);
        $response = $checkOutService->checkIfStoreHasProduct(
            $request->checkout['carts_id'],
            $request->checkout['store_id']
        );
        if(! is_null($response)){
            return response()->json($response);
        }

        return $next($request);
    }
}
