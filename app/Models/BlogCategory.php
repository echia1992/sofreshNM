<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogCategory extends Model
{
    use HasFactory, SlugTrait, PaginateCollection;

    protected $fillable = [
        'name',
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

    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }
}
