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

    const PERCENTAGE = 'percentage';

    const FLAT = 'flat';

    protected $fillable = [
        'store_id',
        'type',
        'amount',
        'is_active',
        'discount_type',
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

    public function productOnDiscounts() {
        return $this->hasMany(ProductOnDiscount::class);
    }
}
