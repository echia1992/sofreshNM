<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductOnDiscount extends Model
{
    use HasFactory;

    protected $fillable = [
        'discount_id',
        'product_id',
        'plan_type_id',
        'percentage',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    function product(){
        return $this->belongsTo(Product::class);
    }


    function planType(){
        return $this->belongsTo(PlanType::class);
    }
}
