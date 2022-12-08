<?php

namespace App\Services\Admin;

use App\Models\Contact;
use App\Models\Discount;
use App\Models\FreeDelivery;
use App\Models\Popup;
use App\Models\Slider;
use App\Models\Sticker;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SettingService {

    function __construct(
        Slider $slider,
        Sticker $sticker,
        Contact $contact,
        FreeDelivery $freeDelivery,
        Discount $discount,
    )
    {
        $this->slider = $slider;
        $this->sticker = $sticker;
        $this->contact = $contact;
        $this->freeDelivery = $freeDelivery;
        $this->discount = $discount;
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

    function addDiscount($data){
        try {
            $discount = null;
            DB::transaction(function() use($data, $discount){
                $discount = $this->discount->create($data);
                if($data['type'] === Discount::PRODUCT && $data['is_active'] === true){
                    $this->addDiscountToAllProduct($data['percentage']);
                }

                if($data['type'] === Discount::PLAN  && $data['is_active'] === true ){
                    $this->addDiscountToAllPlanType($data['percentage']);
                }
            });
            return $discount;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function addDiscountToAllProduct($percentage){
        try {
            DB::table('products')->where('is_active', true)
                ->lazyById()->each(function ($product) use($percentage) {
                    $percentage_price = ($percentage / 100) * $product->price;
                    $discount_price = $product->price - $percentage_price;
                DB::table('products')
                    ->where('id', $product->id)
                    ->update(['discount' => $percentage != 0 ? $discount_price : 0 ]);
            });
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function addDiscountToAllPlanType($percentage){
        try {
            DB::table('plan_types')->where('is_active', true)
                ->lazyById()->each(function ($plan_type) use($percentage) {
                    $decode = json_decode($plan_type->duration, true);
                    $updated_duration = collect($decode)->map(function($duration) use($percentage){
                        $percentage_price = ($percentage / 100) * $duration['price'];
                        $discount_price = $duration['price'] - $percentage_price;
                        $duration = [
                            "days" => $duration['days'],
                            "pdf_url" => $duration['pdf_url'],
                            "price" => $duration['price'],
                            "discount_price" => $percentage != 0 ? $discount_price : 0 
                        ];
                        return $duration;
                    });
                    DB::table('plan_types')
                            ->where('id', $plan_type->id)
                            ->update(['duration' => $updated_duration->all()]);
            });
        } catch (\Throwable $th) {
            throw $th;
        }
    }
    
}