<?php

namespace App\Services\Admin;

use App\Models\Contact;
use App\Models\FreeDelivery;
use App\Models\Popup;
use App\Models\Slider;
use App\Models\Sticker;
use Illuminate\Support\Arr;

class SettingService {

    function __construct(
        Slider $slider,
        Sticker $sticker,
        Contact $contact,
        FreeDelivery $freeDelivery,
    )
    {
        $this->slider = $slider;
        $this->sticker = $sticker;
        $this->contact = $contact;
        $this->freeDelivery = $freeDelivery;
    }

    function addSticker($data){
        try {
            return $this->sticker->updateOrCreate(
                [
                    "name" => $data['name'],
                    "type" => $data['type']
                ],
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

    function addWebsiteContact($data){
        try {
            return $this->contact->updateOrCreate(
                ["is_active" => $data['is_active']],
                Arr::except($data, $data['is_active'])
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getWebsiteContact(){
        try {
            return $this->contact->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getSticker(){
        try {
            return $this->sticker->where('is_active', true)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getSlider(){
        try {
            return $this->slider->where('is_active', true)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function addFreeDelivery($data){
        try {
            return $this->freeDelivery->create($data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
    
}