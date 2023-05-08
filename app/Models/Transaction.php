<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    const SUCCESSFUL = 'successful';

    const PENDING = 'pending';

    const FAILED = 'failed';

    protected $fillable = [
        'user_id',
        'order_id',
        'access_code',
        'reference',
        'amount',
        'customer',
        'status',
    ];

    protected $casts = [
        'customer' => 'array',
    ];

    public function users()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
