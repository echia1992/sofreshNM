<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Extra extends Model
{
    use HasFactory, SlugTrait, SoftDeletes, PaginateCollection;

    protected $fillable = [
        'name',
        'slug',
        'price',
        'is_active',
        'created_by',
        'meta'
    ];

    protected $casts = [
        "meta" => "array"
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'extra_product')
                    ->withTimestamps();
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_extra')->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
