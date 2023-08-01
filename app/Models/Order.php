<?php

namespace App\Models;

use App\Services\User\CartService;
use App\Traits\PaginateCollection;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory, PaginateCollection;

    const PICKUP = 'pickup';

    const DELIVERY = 'delivery';

    const CANCELLED = 'cancelled';

    const COMPLETED = 'completed';

    protected $fillable = [
        'user_id',
        'store_id',
        'carts_id',
        'total_amount',
        'delivery_type',
        'delivery_fee',
        'delivery_address',
        'status',
        'reference',
        'payment_status',
        'order_status',
        'meta',
        'free_delivery'
    ];

    protected $casts = [
        'meta' => 'array',
        'carts_id' => 'array',
        'free_delivery' => 'boolean'
    ];

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function store() {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function courier() {
        return $this->hasOne(Courier::class);
    }

    public function transaction() {
        return $this->hasOne(Transaction::class);
    }

    public function orderDetails(){
        return $this->hasMany(OrderDetails::class);
    }

    public function getCreatedAtAttribute($value) {
        return Carbon::create($value)->diffForHumans();
    }
}
