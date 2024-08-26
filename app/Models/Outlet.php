<?php

namespace App\Models;

use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Outlet extends Model
{
    use HasFactory, SlugTrait;

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean'
    ];
}
