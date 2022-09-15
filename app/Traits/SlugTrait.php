<?php

namespace App\Traits;

use Cviebrock\EloquentSluggable\Sluggable;

trait SlugTrait {

    use Sluggable;
    
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name'
            ]
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}