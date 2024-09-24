<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsLetter extends Model
{
    use HasFactory, PaginateCollection;

    protected $guarded = [];


    function user(){
        return $this->belongsTo(User::class);
    }
}
