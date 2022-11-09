<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        "user_id",
        "courier_id",
        "message",
        "current_location",
        "shipment_id",
        "shipment_status",
        "reference",
        "meta"
    ];

    protected $casts = [
        "meta" => "array"
    ];

    function users(){
        return $this->belongsTo(User::class);
    }

    function courier(){
        return $this->belongsTo(Courier::class);
    }
}
