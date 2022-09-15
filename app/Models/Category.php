<?php

namespace App\Models;

use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory, SlugTrait;

    protected $hidden = ['pivot'];
    
    protected $fillable = [
        "name",
        "description",
        "slug",
        "is_active",
        "meta"
    ];

    protected $cast = [
        "meta" => "object"
    ];

    public function products(){
        return $this->belongsToMany(Product::class, 'category_products')->withTimestamps();
    }
}
