<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ExtraProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        "image",
        "is_active",
        "price",
        "discount",
        "meta",
        "created_by",
        "extra_id"
    ];

    protected $table = 'extra_product';

    protected $casts = [
        "is_active" => "boolean",
        "meta" => "array",
        "image" => "array",
    ];

    function extra(){
        return $this->belongsTo(Extra::class);
    }

}
