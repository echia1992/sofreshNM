<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory, SlugTrait, PaginateCollection;

    protected $hidden = ['pivot'];

    protected $fillable = [
        'name',
        'description',
        'slug',
        'is_active',
        'meta',
        'minimum_price',
        'image',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'category_product')->withTimestamps();
    }
}
