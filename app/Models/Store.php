<?php

namespace App\Models;

use App\Traits\SlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Store extends Model
{
    use HasFactory, SoftDeletes, SlugTrait;

    protected $hidden = ['pivot'];

    protected $fillable = [
        "name",
        "email",
        "image_location",
        "store_map_url",
        "sub_admin",
        "slug",
        "phone_no"
    ];

    protected $cast = [
        'meta' => 'object'
    ];

    public function user(){
        return $this->belongsTo(User::class, 'sub_admin');
    }

    public function products(){
        return $this->belongsToMany(Product::class, 'store_product')->withTimestamps();;
    }
}
