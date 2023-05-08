<?php

namespace App\Models;

use App\Traits\PaginateCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FreeDelivery extends Model
{
    use HasFactory, PaginateCollection;

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'store_id',
        'is_active',
        'from',
        'to',
        'meta',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'meta' => 'array',
        'from' => 'date:Y-m-d',
        'to' => 'date:Y-m-d',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class)
                ->where('is_active', true);
    }
}
