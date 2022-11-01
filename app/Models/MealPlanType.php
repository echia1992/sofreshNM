<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MealPlanType extends Model
{
    use HasFactory, SlugTrait, PaginateCollection;

    protected $fillable = [
        'name',
        'description',
        'slug',
        'image',
        'is_active',
        'meta'
    ];

    protected $casts = [
        "image" => "array",
        "meta" => "array",
        "is_active" => "boolean"
    ];


    function mealPlans(){
        return $this->hasMany(MealPlan::class);
    }
}
