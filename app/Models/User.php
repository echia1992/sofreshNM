<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Constants\Constants;
use App\Traits\PaginateCollection;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, PaginateCollection;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_no',
        'meta',
        "is_active",
        'role',
        'address'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'meta' => "array",
        "is_active" => 'boolean'
    ];

    protected function password(): Attribute {
        return Attribute::make(
            set: fn($value) => bcrypt($value)
        );
    }

    public function store(){
        return $this->hasOne(Store::class, 'sub_admin');
    }

    function hasRole(string $role): bool
    {
        return $this->user->role = $role;
    }

    function scopeSubAdmin($query, $value){
        return $query->where('id', $value)
                    ->where('role', Constants::SUB_ADMIN);
    }

    function scopeAdmin($query){
        return $query->where('role', Constants::ADMIN);
    }

    // function scopeSubAdminofOrder(Builder $query, Order $order)
    // {
    //     return $query->where('role', Constants::SUB_ADMIN)
    //                 ->where()
    // }


    function carts(){
        return $this->hasMany(Cart::class)->orderBy('created_at', 'desc');
    }

    function activeCarts(){
        return $this->hasMany(Cart::class)
                    ->where('is_active', true)
                    ->orderBy('created_at', 'desc');
    }

    function orders(){
        return $this->hasMany(Order::class);
    }

    function couriers(){
        return $this->hasMany(Courier::class);
    }

    function transactions(){
        return $this->hasMany(Transaction::class);
    }

    function shipments(){
        return $this->hasMany(Shipment::class);
    }





}
