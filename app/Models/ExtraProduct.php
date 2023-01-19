<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExtraProduct extends Model
{
    use HasFactory;

    protected $casts = [
        'image' => 'array',
        'is_active' => 'boolean'
    ];

    // function extra(){
    //     return $this->belongsTo(Extra::class);
    // }

    protected $table = 'extra_product';
}
