<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ProductStore extends Pivot
{
    protected $table = 'product_store';

    protected $casts = [
        'image' => 'array',
        'is_active' => 'boolean',
    ];

    public function product() {
        return $this->belongsTo(Product::class);
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }

    // public function productExtras()
    // {
    //     return $this->hasManyThrough(Extra::class, ExtraProduct::class);
    // }
}
