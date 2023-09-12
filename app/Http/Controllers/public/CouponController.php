<?php

namespace App\Http\Controllers\public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CouponRequest;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $validated = $request->validate([
            'code' => [
                'bail', 
                'required', 
                Rule::exists(Coupon::class)
            ]
        ]);

        $coupon = Coupon::select(['type', 'amount_type', 'amount', 'is_active'])->where('code', $validated['code'])->first();
        if($coupon->is_active == false){
            return response()->json([
                'status' => false,
                'message' => 'Inactive coupon code'
            ]);
        }
        return $coupon;

    }
}
