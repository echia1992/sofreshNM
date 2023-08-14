<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanType extends Model
{
    use HasFactory, SlugTrait, PaginateCollection;

    protected $fillable = [
        'plan_id',
        'name',
        'description',
        'slug',
        'image',
        'is_active',
        'meta',
        'duration',
    ];

    protected $casts = [
        'image' => 'array',
        'meta' => 'array',
        'is_active' => 'boolean',
        'duration' => 'array',
    ];

    public function plan() {
        return $this->belongsTo(Plan::class, 'plan_id');
    }

    public function stores() {
        return $this->belongsToMany(Store::class)->using(PlanTypeStore::class);
    }

    public function reviews(){
        return $this->hasMany(CustomerReview::class);
    }
}
