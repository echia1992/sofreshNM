<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CheckOut extends Model
{
    use HasFactory;

    protected $fillable = [
        "user_id",
        "store_id",
        "carts_id",
        "total_amount",
        "delivery_type",
        "delivery_fee",
        "status",
        "reference",
        "meta"
    ];

    protected $casts = [
        "meta" => "array",
        "carts_id" => "array"
    ];

    function users(){
        return $this->belongsTo(User::class);
    }

    function stores(){
        return $this->belongsTo(Store::class);
    }

    function courier(){
        return $this->hasOne(Courier::class);
    }
}
