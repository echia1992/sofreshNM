<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\SlugOptions;

class BlogCategory extends Model
{
    use HasFactory, SlugTrait, PaginateCollection;

    protected $fillable = [
        'title',
        'slug',
        'images',
        'description',
        'is_active',
        'meta',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'images' => 'array',
        'meta' => 'array',
    ];

    public function blogs() {
        return $this->hasMany(Blog::class);
    }    
    
    public function getSlugOptions(): SlugOptions {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    public function getRouteKeyName(): string {
        return 'slug';
    }

}
