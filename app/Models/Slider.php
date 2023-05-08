<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory, SlugTrait, PaginateCollection;

    protected $fillable = [
        'name',
        'is_active',
        'type',
        'image',
        'video',
        'text_on_image',
        'meta',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'image' => 'array',
        'meta' => 'array',
    ];
}
