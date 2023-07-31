<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryPoint extends Model
{
    use HasFactory, SlugTrait, PaginateCollection;

    protected $fillable = [
        'store_id',
        'name',
        'slug',
        'price',
        'longitude',
        'latitude',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function store() {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function deliveryPointOnFreeDelivery(){
        return $this->hasOne(DeliveryPointOnFreeDelivery::class, 'delivery_point_id', 'id')->where('is_active', 1);
    }
}
