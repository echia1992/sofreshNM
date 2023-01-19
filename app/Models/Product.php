<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SlugTrait, SoftDeletes, PaginateCollection;

    // protected $hidden = ['pivot'];

    protected $fillable = [
        "name",
        "image",
        "slug",
        "is_active",
        "price",
        "discount",
        "meta",
        "description",
        "deleted_at",
        "created_by"
    ];

    protected $casts = [
        "meta" => "array",
        "image" => "array",
    ];

    public function categories(){
        return $this->belongsToMany(Category::class, 'category_product')->withTimestamps();;
    }

    public function mealPlans(){
        return $this->belongsToMany(MealPlan::class, MealPlanProduct::class)
                    ->withPivot(['id', 'meal_plan_type_id', 'meal_plan_id', 'product_id'])
                    ->withTimestamps();;
    }

    // public function stores(){
    //     return $this->belongsToMany(Store::class, 'product_store')
    //                  ->withPivot(['id','is_active', 'price', 'discount', 'image', 'assigned_by', 'free_delivery', 'quantity'])
    //                  ->withTimestamps()
    //                  ->orderBy('created_at', 'desc');
    // }

    function getActiveExtraProdct(){
        return $this->belongsToMany(Extra::class, ExtraProduct::class)
                ->wherePivot('is_active', true)->orderBy('created_at', 'desc')
                ->withPivot(['id', 'price', 'discount', 'assigned_by', 'quantity', 'image'])
                ->orderBy('created_at', 'desc');
    }

    function user(){
        return $this->belongsTo(User::class, 'created_by');
    }

    public function stores()
    {
        return $this->belongsToMany(Store::class)->using(ProductStore::class);
    }

    function carts(){
        return $this->hasMany(Cart::class);
    }

    public function extras()
    {
        return $this->belongsToMany(Extra::class, 'extra_product')
        ->withPivot(['id', 'is_active', 'name', 'price'])
        ->withTimestamps();
    }

}
