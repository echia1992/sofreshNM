<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory, PaginateCollection;

    const PICKUP = "pickup";
    const DELIVERY = "delivery";

    const CANCELLED = "cancelled";
    const COMPLETED = "completed";

 
    protected $fillable = [
        "user_id",
        "store_id",
        "carts_id",
        "total_amount",
        "delivery_type",
        "delivery_fee",
        "delivery_address",
        "status",
        "reference",
        "payment_status",
        "order_status",
        "meta",
    ];

    protected $casts = [
        "meta" => "array",
        "carts_id" => "array"
    ];

    function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    function store(){
        return $this->belongsTo(Store::class, 'store_id');
    }

    function courier(){
        return $this->hasOne(Courier::class);
    }

    function transaction(){
        return $this->hasOne(Transaction::class);
    }

    function getCreatedAtAttribute($value){
        return Carbon::create($value)->diffForHumans();
    }


}
