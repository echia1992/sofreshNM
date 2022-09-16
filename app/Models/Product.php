<?php

namespace App\Models;

use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SlugTrait, SoftDeletes;

    protected $hidden = ['pivot'];

    protected $fillable = [
        "name",
        "image",
        "slug",
        "is_active",
        "price",
        "promo_price",
        "meta",
        "deleted_at"
    ];

    protected $cast = [
        "meta" => "object"
    ];

    public function categories(){
        return $this->belongsToMany(Category::class, 'category_products')->withTimestamps();;
    }

    public function stores(){
        return $this->belongsToMany(Store::class, 'store_product')->withTimestamps();;
    }
}
