<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CheckOut extends Model
{
    use HasFactory, PaginateCollection;

    const PAID = "paid";
    const UNPAID = "unpaid";

    const PICKUP = "pickup";
    const ORDER = "order";

    protected $fillable = [
        "user_id",
        "store_id",
        "carts_id",
        "total_amount",
        "delivery_type",
        "delivery_fee",
        "status",
        "reference",
        "payment_status",
        "order_status",
        "meta"
    ];

    protected $casts = [
        "meta" => "array",
        "carts_id" => "array"
    ];

    function users(){
        return $this->belongsTo(User::class, 'user_id');
    }

    function stores(){
        return $this->belongsTo(Store::class, 'store_id');
    }

    function courier(){
        return $this->hasOne(Courier::class);
    }

    function transaction(){
        return $this->hasOne(Transaction::class);
    }
}
