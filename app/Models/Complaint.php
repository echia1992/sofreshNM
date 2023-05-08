<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone_no',
        'subject',
        'meta',
        'content',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'meta' => 'object',
    ];
}
