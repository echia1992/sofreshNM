<?php

namespace App\Services\Admin;

use App\Models\Contact;
use App\Models\Discount;
use App\Models\FreeDelivery;
use App\Models\PlanType;
use App\Models\Product;
use App\Models\ProductOnDiscount;
use App\Models\Slider;
use App\Models\Sticker;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SettingService
{
    private $slider;

    private $sticker;

    private $contact;

    private $freeDelivery;

    private $discount;

    private $productOnDiscount;

    public function __construct(
        Slider $slider,
        Sticker $sticker,
        Contact $contact,
        FreeDelivery $freeDelivery,
        Discount $discount,
        ProductOnDiscount $productOnDiscount
    ) {
        $this->slider = $slider;
        $this->sticker = $sticker;
        $this->contact = $contact;
        $this->freeDelivery = $freeDelivery;
        $this->discount = $discount;
        $this->productOnDiscount = $productOnDiscount;
    }

    public function addSticker($data, $sticker) {
        try {
            return $this->sticker->updateOrCreate(
                [
                    'id' => $sticker?->id,
                ],
                $data
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function addSlider($data) {
        try {
            return $this->slider->updateOrCreate(
                ['name' => $data['name']],
                Arr::except($data, $data['name'])
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function addWebsiteContact($data) {
        try {
            return $this->contact->updateOrCreate(
                ['is_active' => $data['is_active']],
                Arr::except($data, $data['is_active'])
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getWebsiteContact() {
        try {
            return $this->contact->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getSticker($request) {
        try {
            return $this->sticker->where('is_active', true)
                    ->where('type', $request->type)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getSlider() {
        try {
            return $this->slider->where('is_active', true)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function addFreeDelivery($data) {
        try {
           DB::transaction(function() use($data){
                $freeDelivery = $this->freeDelivery->create($data);
                collect($data['delivery_point_ids'])->each(function($deliveryPointId) use($freeDelivery){
                    $freeDelivery->deliveryPointsOnFreeDelivery()->create(['delivery_point_id' => $deliveryPointId]);
                });
                
           });
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function addDiscount($data) {
        try {
            DB::transaction(function () use ($data) {
                $discount = $this->discount->create($data);
              
                if ($data['type'] === Discount::PRODUCT && $data['is_active'] === true) {
                    $this->addDiscountToAllProduct($discount);
                }

                if ($data['type'] === Discount::PLAN && $data['is_active'] === true) {
                    $this->addDiscountToAllPlanType($discount);
                }

                if ($data['type'] === Discount::SELECTION && $data['is_active'] === true) {
                    $this->addDiscountToSelectedProduct($discount, $data['selection']);
                }
            });
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    private function calculatePercentage($percentage, $price) {
        $percentage_price = ($percentage / 100) * $price;
        $discount_price = $price - $percentage_price;

        return $discount_price;
    }

    private function getDiscountOfPlanDurations($decode, $discount) {
        $updated_duration = collect($decode)->map(function ($duration) use ($discount) {
            if(is_object($discount)){
                if($discount->discount_type === Discount::PERCENTAGE){
                    $discount_price = $this->calculatePercentage($discount->amount, $duration['price']);
                }
                if($discount->discount_type === Discount::FLAT){
                    $discount_price = $discount->amount;
                }
            }else {
                $discount_price = 0;
            }
            $duration = [
                'days' => $duration['days'],
                'pdf_url' => $duration['pdf_url'],
                'price' => $duration['price'],
                'discount_price' => $discount_price,
            ];

            return $duration;
        });

        return $updated_duration->all();
    }

    public function addDiscountToAllProduct($discount) {
        try {
            DB::table('products')->where('is_active', true)
                ->lazyById()->each(function ($product) use ($discount) {

                    if(is_object($discount)){
                        if($discount->discount_type === Discount::PERCENTAGE){
                            $discount_price = $this->calculatePercentage($discount->amount, $product->price);
                        }
                        if($discount->discount_type === Discount::FLAT){
                            $discount_price = $discount->amount;
                        }
                    }else {
                        $discount_price = 0;
                    }
                   
                    DB::table('products')
                        ->where('id', $product->id)
                        ->update(['discount' =>  $discount_price ]);
                });
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function addDiscountToAllPlanType($discount) {
        try {
            DB::table('plan_types')->where('is_active', true)
                ->lazyById()->each(function ($plan_type) use ($discount) {
                    $decode = json_decode($plan_type->duration, true);
                    $updated_duration = $this->getDiscountOfPlanDurations($decode, $discount);
                    DB::table('plan_types')
                        ->where('id', $plan_type->id)
                        ->update(['duration' => $updated_duration]);
                });
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function addDiscountToSelectedProduct($discount, $discount_data) {
        DB::transaction(function () use ($discount, $discount_data) {
            $discount->productOnDiscounts()->createMany($discount_data);

            collect($discount_data)->each(function ($products) use($discount) {
                if (Arr::exists($products, 'product_id')) {
                    $product = Product::where('id', $products['product_id'])->first();
                    if($discount->discount_type === Discount::PERCENTAGE){
                        $discount_price = $this->calculatePercentage($discount->amount, $product->price);
                    }
                    if($discount->discount_type === Discount::FLAT){
                        $discount_price = $discount->amount;
                    }
                    $product->update([
                        'discount' => $discount_price,
                    ]);
                }

                if (Arr::exists($products, 'plan_type_id')) {
                    $plan_type = PlanType::where('id', $products['plan_type_id'])->first();
                    $updated_duration = $this->getDiscountOfPlanDurations($plan_type->duration, $discount);
                    $plan_type->update([
                        'duration' => $updated_duration,
                    ]);
                }
            });
        });
    }
}
