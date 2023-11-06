<?php

namespace App\Models;

use App\Enums\PolicyTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'sections' => 'array',
        // 'type' => PolicyTypeEnum::class
    ];
}
