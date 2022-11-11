<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    const SUCCESSFUL = "successful";
    const PENDING = "pending";
    const FAILED = "failed";

    protected $fillable = [
        "user_id",
        "check_out_id",
        "transaction_id",
        "reference",
        "amount",
        "customer",
        "status"
    ];

    protected $casts = [
        "customer" => 'array'
    ];

    function users(){
        return $this->belongsTo(User::class);
    }

    function checkout(){
        return $this->belongsTo(CheckOut::class);
    }
}
