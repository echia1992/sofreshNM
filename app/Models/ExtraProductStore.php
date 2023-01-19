<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExtraProductStore extends Model
{
    use HasFactory;

    protected $casts = [
        'image' => 'array',
        'is_active' => 'boolean'
    ];

    protected $table = 'extra_product_store';
}
