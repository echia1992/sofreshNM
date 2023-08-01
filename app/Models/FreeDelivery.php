<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FreeDelivery extends Model
{
    use HasFactory, PaginateCollection;

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'store_id',
        'is_active',
        'start_date',
        'end_date',
        'meta',
        'delivery_point_id',
        'title',
        'description'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'meta' => 'array',
        'start_date' => 'datetime:Y-m-d h:m:i',
        'end_date' => 'datetime:Y-m-d h:m:i'

    ];

    public function store() {
        return $this->belongsTo(Store::class)
                ->where('is_active', true);
    }

    public function deliveryPointsOnFreeDelivery(){
        return $this->hasMany(DeliveryPointOnFreeDelivery::class, 'free_delivery_id', 'id');
    }

    function toggleStatus(){
        return $this->is_active = !$this->is_active;
    }
}
