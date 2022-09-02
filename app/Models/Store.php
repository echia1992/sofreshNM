<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;


class Store extends Model
{
    use HasFactory, Sluggable;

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

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name'
            ]
        ];
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function user(){
        return $this->belongsTo(User::class, 'sub_admin');
    }
}
