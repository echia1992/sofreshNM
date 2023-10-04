<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Constants\Constants;
use App\Traits\PaginateCollection;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Models\Role;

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
        'is_active',
        'gender',
        'role',
        'address',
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
        'meta' => 'array',
        'is_active' => 'boolean',
    ];

    protected function password(): Attribute {
        return Attribute::make(
            set: fn ($value) => bcrypt($value)
        );
    }

    public function store() {
        return $this->hasOne(Store::class, 'sub_admin');
    }

    public function hasRole(string $role): bool {
        return $this->user->role = $role;
    }

    public function scopeSubAdmin($query, $value) {
        return $query->where('id', $value)
                    ->where('role', Constants::SUB_ADMIN);
    }

    public function isAdmin(){
        return $this->role === Constants::ADMIN;
    }

    public function isSubAdmin(){
        return $this->role === Constants::SUB_ADMIN;
    }


    public function scopeAdmin($query) {
        return $query->where('role', Constants::ADMIN);
    }

    // function scopeSubAdminofOrder(Builder $query, Order $order)
    // {
    //     return $query->where('role', Constants::SUB_ADMIN)
    //                 ->where()
    // }

    public function carts() {
        return $this->hasMany(Cart::class)->orderBy('created_at', 'desc');
    }

    public function activeCarts() {
        return $this->hasMany(Cart::class)
                    ->where('is_active', true)
                    ->orderBy('created_at', 'desc');
    }

    public function orders() {
        return $this->hasMany(Order::class);
    }

    public function couriers() {
        return $this->hasMany(Courier::class);
    }

    public function transactions() {
        return $this->hasMany(Transaction::class);
    }

    public function shipments() {
        return $this->hasMany(Shipment::class);
    }

    public function reviews(){
        return $this->hasMany(CustomerReview::class);
    }
}
