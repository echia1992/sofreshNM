<?php

namespace App\Http\Middleware;

use App\Services\User\CartService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class CheckProductQuantityInStore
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
        $cartService = App::make(CartService::class);
        if (! is_null($request->cart->product_id)) {
            $quantity = $cartService->checkProductQuantityInStore($request->cart);
            if ($quantity['quantity'] == 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product Not in Store',
                    'data' => [],
                ]);
            }

            return $next($request);
        }

        return $next($request);
    }
}
