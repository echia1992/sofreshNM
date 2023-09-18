<?php

namespace App\Models;

use App\Enums\ReviewTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerReview extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'review_status' => ReviewTypeEnum::class
    ];


    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function product(){
        return $this->belongsTo(Product::class);
    }

    public function planType(){
        return $this->belongsTo(PlanType::class, 'plan_type_id', 'id');
    }

    public function store(){
        return $this->belongsTo(Store::class);
    }
}
