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
        "deleted_at",
        "created_by"
    ];

    protected $casts = [
        "meta" => "object",
        "image" => "array"
    ];

    public function categories(){
        return $this->belongsToMany(Category::class, 'category_product')->withTimestamps();;
    }

    public function mealPlans(){
        return $this->belongsToMany(MealPlan::class, 'mealplan_product')->withTimestamps();;
    }

    public function stores(){
        return $this->belongsToMany(Store::class, 'store_product')
                     ->withPivot(['id','is_active', 'price', 'discount', 'assigned_by', 'free_delivery', 'quantity'])
                     ->withTimestamps()
                     ->orderBy('created_at', 'desc');
    }

    function user(){
        return $this->belongsTo(User::class, 'created_by');
    }

    function carts(){
        return $this->hasMany(Cart::class);
    }

}
