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
        "sub_admin",
        "slug",
        "phone_no",
        "longitude",
        "latitude"
    ];

    protected $casts = [
        'meta' => 'object',
        "image" => 'array',
    ];

    public function user(){
        return $this->belongsTo(User::class, 'sub_admin');
    }

    function getActiveProducts(){
        return $this->belongsToMany(Product::class, ProductStore::class)
                ->wherePivot('is_active', true)->orderBy('created_at', 'desc')
                ->withPivot(['id', 'price', 'discount', 'assigned_by', 'quantity', 'free_delivery', 'image'])
                ->orderBy('created_at', 'desc');
    }

    function getActiveExtras(){
        return $this->belongsToMany(Extra::class, ExtraProductStore::class)
                ->wherePivot('is_active', true)->orderBy('created_at', 'desc')
                ->withPivot(['id', 'price', 'discount', 'assigned_by', 'quantity', 'image'])
                ->orderBy('created_at', 'desc');
    }

    public function mealPlans(){
        return $this->belongsToMany(MealPlan::class, MealPlanStore::class)
                ->withPivot(['id', 'meal_plan_type_id', 'is_active', 'price', 'discount', 'assigned_by', 'free_delivery', 'quantity', 'image'])
                ->withTimestamps()
                ->orderBy('created_at', 'desc');
    }

    function getActiveMealPlans(){
        return $this->belongsToMany(MealPlan::class, MealPlanStore::class)
            ->wherePivot('is_active', true)->orderBy('created_at', 'desc')
            ->withPivot(['id', 'meal_plan_type_id', 'is_active', 'price', 'discount', 'assigned_by', 'free_delivery', 'quantity', 'image'])
            ->orderBy('created_at', 'desc');    
    }

    public function products()
    {
        return $this->belongsToMany(Product::class)
                    ->using(ProductStore::class)
                    ->withPivot(['id','is_active', 'price', 'discount', 'assigned_by', 'free_delivery', 'quantity', 'image'])
                    ->orderBy('created_at', 'desc');
    }

    public function extras()
    {
        return $this->belongsToMany(Extra::class, 'extra_product_store')
                    ->withPivot(['id','is_active', 'price', 'discount', 'assigned_by', 'quantity', 'image'])
                    ->orderBy('created_at', 'desc');
    }

    public function planTypes()
    {
        return $this->belongsToMany(PlanType::class)
                    ->using(PlanTypeStore::class)
                    ->withPivot(['id', 'plan_id', 'plan_type_id', 'duration', 'assigned_by', 'is_active', 'image'])
                    ->orderBy('created_at', 'desc');
    }

    function carts(){
        return $this->hasMany(Cart::class);
    }

    function checkouts(){
        return $this->hasMany(CheckOut::class)->latest();
    }

    


}
