<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory, SlugTrait, PaginateCollection;

    protected $fillable = [
        'name',
        'email',
        'description',
        'slug',
        'image',
        'is_active',
        'discout',
        'meta',
    ];

    protected $casts = [
        'image' => 'array',
        'meta' => 'array',
        'is_active' => 'boolean',
    ];

    public function planTypes()
    {
        return $this->hasMany(PlanType::class);
    }
}
