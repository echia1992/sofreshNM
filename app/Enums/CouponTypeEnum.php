<?php

namespace App\Enums;

enum CouponTypeEnum: string {
    case ORDER = "order";
    case DELIVERY = "delivery";
}