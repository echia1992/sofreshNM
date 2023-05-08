<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    use HasFactory, PaginateCollection;

    const PRODUCT = 'product';

    const PLAN = 'plan';

    const SELECTION = 'selection';

    protected $fillable = [
        'store_id',
        'type',
        'percentage',
        'is_active',
        'from',
        'to',
        'meta',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'meta' => 'array',
        'from' => 'date:Y-m-d',
        'to' => 'date:Y-m-d',
    ];

    public function productOnDiscount()
    {
        return $this->hasMany(ProductOnDiscount::class);
    }
}
