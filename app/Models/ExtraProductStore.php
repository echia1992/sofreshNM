<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ExtraProductStore extends Pivot
{
    use HasFactory;

    protected $casts = [
        'is_active' => 'boolean',
        "meta" => "array",
        "image" => "array"
    ];

    protected $table = 'extra_product_store';
}
