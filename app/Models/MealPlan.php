<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MealPlan extends Model
{
    use HasFactory, SlugTrait, PaginateCollection;

    protected $fillable = [
        'name',
        'meal_plan_type_id',
        'description',
        'price',
        'slug',
        'is_active',
        'image'
    ];

    protected $casts = [
        'meta' => 'array',
        'image' => 'array'
    ];

    public function mealPlanTypes(){
        return $this->belongsTo(MealPlanType::class, 'meal_plan_type_id');
    }

    public function products(){
        return $this->belongsToMany(Product::class, MealPlanProduct::class)
                    ->withPivot(['id', 'meal_plan_type_id', 'product_id'])
                    ->withTimestamps();;
    }

    public function stores(){
        return $this->belongsToMany(Store::class, MealPlanStore::class)
                ->withPivot(['id', 'meal_plan_type_id', 'is_active', 'price', 'discount', 'assigned_by', 'free_delivery', 'quantity', 'image'])
                ->withTimestamps();
    }

}
