<?php

namespace App\Models;

use App\Enums\CouponTypeEnum;
use App\Traits\PaginateCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory, PaginateCollection;

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'type' => CouponTypeEnum::class
    ];
}
