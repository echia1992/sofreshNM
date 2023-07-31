<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryPointOnFreeDelivery extends Model
{
    use HasFactory;

    protected $guarded = [];

    public $hidden = [
        "created_at",
        "updated_at"
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    function deliveryPoint(){
        return $this->belongsTo(DeliveryPoint::class, 'delivery_point_id', 'id');
    }
}
