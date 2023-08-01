<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory, PaginateCollection;

    protected $guarded = [];

    protected $casts = [
        'meta' => 'array',
        'extras' => 'array',
        'is_active' => 'boolean',
        'delivery_start_date' => 'datetime:Y-m-d h:m:i'
    ];

    public function users() {
        return $this->belongsTo(User::class);
    }

    public function store() {
        return $this->belongsTo(Store::class);
    }

    public function product() {
        return $this->belongsTo(Product::class);
    }

    public function mealPlan() {
        return $this->belongsTo(MealPlan::class);
    }

    public function planType() {
        return $this->belongsTo(PlanType::class);
    }
}
