<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetailExtra extends Model
{
    use HasFactory;

    protected $guarded = [];


    function extra(){
        return $this->belongsTo(Extra::class);        
    }
}
