<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    use HasFactory, PaginateCollection;

    const PRODUCT = 'products';

    const PLAN_TYPE = 'plan_types';

    const SELECTION = 'selections';

    const PERCENTAGE = 'percentage';

    const FLAT = 'flat';

    protected $fillable = [
        'store_id',
        'applied_to',
        'is_active',
        'discount',
        'type',
        'start_date',
        'end_date',
        'name',
        'meta'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'meta' => 'array',
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d',
    ];

    public function productOnDiscounts() {
        return $this->hasMany(ProductOnDiscount::class);
    }
}
