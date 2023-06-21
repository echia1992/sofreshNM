<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketingItem extends Model
{
    use HasFactory, SlugTrait, PaginateCollection;

    protected $fillable = [
        'name',
        'caption',
        'link',
        'image',
        'is_active',
        'meta'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'meta' => 'array'
    ];
    
}
