<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class MealPlanStore extends Pivot
{
    use HasFactory;

    protected $table = 'mealplan_store';

    protected $casts = [
        'image' => 'array',
        'is_active' => 'boolean'
    ];
}
