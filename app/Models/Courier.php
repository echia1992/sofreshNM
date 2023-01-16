<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courier extends Model
{
    use HasFactory;

    protected $fillable = [
        "name",
        "user_id",
        "check_out_id",
        "redis_key",
        "rate_id",
        "to_address",
        "estimated_days",
        "delivery_fee",
        "is_active",
        "meta"
    ];

    protected $casts = [
        "meta" => "array",
        "to_address" => "array",
        "is_active" => 'boolean'
    ];


    function checkOut(){
        return $this->belongsTo(CheckOut::class);
    }

    function users(){
        return $this->belongsTo(User::class);
    }

    function shipment(){
        return $this->hasOne(Shipment::class);
    }


}
