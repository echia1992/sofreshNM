<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanTypeStore extends Model
{
    use HasFactory;

    protected $table = 'plan_type_store';
    
    protected $casts = [
        'image' => 'array',
        'is_active' => 'boolean'
    ];
}
