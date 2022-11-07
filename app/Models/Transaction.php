<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $guarded = [];


    function users(){
        return $this->belongsTo(User::class);
    }

    function checkout(){
        return $this->belongsTo(CheckOut::class);
    }
}
