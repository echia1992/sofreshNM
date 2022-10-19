<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ProductStore extends Pivot
{
    protected $table = 'product_store';

    protected $casts = [
        'image' => 'array',
        'is_active' => 'boolean'
    ];
    
    
    function product(){
        return $this->belongsTo(Product::class);
    }
}
