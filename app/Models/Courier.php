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
        "checkout_ids",
        "redis_key",
        "rate_id",
        "to_address",
        "estimated_days",
        "delivery_fee",
        "meta"
    ];

    protected $casts = [
        "meta" => "array",
        "checkout_ids" => "array",
        "to_address" => "array"
    ];


    function checkOut(){
        return $this->belongsTo(CheckOut::class);
    }

    function users(){
        return $this->belongsTo(User::class);
    }


}
