<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sticker extends Model
{
    use HasFactory, SlugTrait, PaginateCollection;

    protected $fillable = [
        "name",
        'description',
        'is_active',
        'meta'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'meta' => 'object'
    ];
}
