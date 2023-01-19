<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class PlanTypeStore extends Pivot
{
    use HasFactory;

    protected $table = 'plan_type_store';

    protected $casts = [
        'image' => 'array',
        "duration" => 'array',
        'is_active' => 'boolean'
    ];

    function planTypes(){
        return $this->belongsTo(PlanType::class);
    }
}
