<?php

namespace App\Traits;


trait PercentageCalculation {

    public function calculatePercentage($percentage, $price) {
        $percentage_price = ($percentage / 100) * $price;
        $discount_price = $price - $percentage_price;
        return $discount_price;
    }
}