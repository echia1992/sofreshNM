<?php

namespace App\Services\Admin;

use App\Models\Slider;
use App\Models\Sticker;
use Illuminate\Support\Arr;

class SettingService {

    function __construct(
        Slider $slider,
        Sticker $sticker
    )
    {
        $this->slider = $slider;
        $this->sticker = $sticker;
    }

    function addSticker($data){
        try {
            return $this->sticker->updateOrCreate(
                ["name" => $data['name']],
                Arr::except($data, $data['name'])
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function addSlider($data) {
        try {
            return $this->slider->updateOrCreate(
                ["name" => $data['name']],
               Arr::except($data, $data['name'])
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }
    
}