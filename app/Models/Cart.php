<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory, PaginateCollection;

    protected $fillable = [
        'user_id',
        'product_id',
        'store_id',
        'plan_type_id',
        'quantity',
        'meta',
        'is_active',
        'extras',
        "total_amount"
    ];

    protected $casts = [
        'meta' => 'array',
        'extras' => 'array',
        'is_active' => 'boolean'
    ];

    function users(){
        return $this->belongsTo(User::class);
    }

    function store(){
        return $this->belongsTo(Store::class);
    }

    function product(){
        return $this->belongsTo(Product::class);
    }

    function mealPlan(){
        return $this->belongsTo(MealPlan::class);
    }

    function planType(){
        return $this->belongsTo(PlanType::class);
    }
}
