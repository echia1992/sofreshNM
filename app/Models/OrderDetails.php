<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetails extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'extras' => 'array'
    ];

    function order(){
        return $this->belongsTo(Order::class);
    }

    function orderDetailExtras(){
        return $this->hasMany(OrderDetailExtra::class);
    }

    function product(){
        return $this->belongsTo(Product::class);
    }
}
