<?php

namespace App\Services\Admin;

use App\Enums\CouponTypeEnum;
use App\Models\Coupon;
use App\Traits\PercentageCalculation;
use Illuminate\Support\Facades\Log;

class CouponService {

    use PercentageCalculation;

    private $coupon;

    function __construct(Coupon $coupon)
    {
        $this->coupon = $coupon;
    }


    function calculateCoupon($coupon, $amount){

        if($coupon->amount_type == 'percentage'){
            $amount = $this->calculatePercentage($coupon->amount, $amount);
        }

        if($coupon->amount_type == 'flat'){
            $amount = $amount - $coupon->amount;
        }

        $coupon->increment('no_of_time_used', 1);
        if($coupon->no_of_time_used == $coupon->no_of_use){
            $coupon->is_active = false;
        }
        $coupon->save();

        return $amount;
    }


}