<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;

class Store extends Model
{
    use HasFactory, SoftDeletes, SlugTrait, PaginateCollection;

    protected $hidden = ['pivot'];

    protected $fillable = [
        "name",
        "email",
        "image",
        "store_map_url",
        "sub_admin",
        "slug",
        "phone_no",
        "longitude",
        "latitude"
    ];

    protected $casts = [
        'meta' => 'object'
    ];

    public function user(){
        return $this->belongsTo(User::class, 'sub_admin');
    }

    public function products(){
        return $this->belongsToMany(Product::class, 'store_product')
                ->withPivot(['id','is_active', 'price', 'discount', 'assigned_by', 'free_delivery', 'quantity'])
                ->withTimestamps()
                ->orderBy('created_at', 'desc');
    }

    function getActiveProducts(){
        return $this->belongsToMany(Product::class, 'store_product')
                ->wherePivot('is_active', true)->orderBy('created_at', 'desc')
                ->withPivot(['id', 'price', 'discount', 'assigned_by']);
    }

    public function mealPlans(){
        return $this->belongsToMany(MealPlan::class, 'store_mealplan')
                ->withPivot(['id','is_active', 'price', 'discount', 'assigned_by', 'free_delivery', 'quantity'])
                ->withTimestamps()
                        ->orderBy('created_at', 'desc');
    }

    function getActiveMealPlans(){
        return $this->belongsToMany(MealPlan::class, 'store_mealplan')
            ->wherePivot('is_active', true)->orderBy('created_at', 'desc')
            ->withPivot(['id', 'is_active', 'assigned_by']);
    }

    function carts(){
        return $this->hasMany(Cart::class);
    }

}
