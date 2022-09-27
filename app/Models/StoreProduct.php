<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class StoreProduct extends Pivot
{
    protected $table = 'store_product';
    
    
    function product(){
        return $this->belongsTo(Product::class);
    }
}
