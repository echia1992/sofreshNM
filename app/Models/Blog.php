<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory, SlugTrait, PaginateCollection;

    protected $fillable = [
        'blog_category_id',
        'name',
        'slug',
        'images',
        'article',
        'is_active',
        'meta',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'images' => 'array',
        'meta' => 'array',
    ];

    public function blogCategories()
    {
        return $this->belongsTo(BlogCategory::class);
    }
}
