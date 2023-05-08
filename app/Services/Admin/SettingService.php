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

class SettingService
{
    private $slider;

    private $sticker;

    private $contact;

    private $freeDelivery;

    private $discount;

    private $productOnDiscount;

    public function __construct(

    ) {
        $this->slider = new Slider();
        $this->sticker = new Sticker();
        $this->contact = new Contact();
        $this->freeDelivery = new FreeDelivery();
        $this->discount = new Discount();
        $this->productOnDiscount = new ProductOnDiscount();
    }

    public function addSticker($data, $sticker)
    {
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

    public function addSlider($data)
    {
        try {
            return $this->slider->updateOrCreate(
                ['name' => $data['name']],
                Arr::except($data, $data['name'])
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function addWebsiteContact($data)
    {
        try {
            return $this->contact->updateOrCreate(
                ['is_active' => $data['is_active']],
                Arr::except($data, $data['is_active'])
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getWebsiteContact()
    {
        try {
            return $this->contact->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getSticker()
    {
        try {
            return $this->sticker->where('is_active', true)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getSlider()
    {
        try {
            return $this->slider->where('is_active', true)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function addFreeDelivery($data)
    {
        try {
            return $this->freeDelivery->create($data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function addDiscount($data)
    {
        try {
            DB::transaction(function () use ($data) {
                $discount = $this->discount->create($data);
                if ($data['type'] === Discount::PRODUCT && $data['is_active'] === true) {
                    $this->addDiscountToAllProduct($data['percentage']);
                }

                if ($data['type'] === Discount::PLAN && $data['is_active'] === true) {
                    $this->addDiscountToAllPlanType($data['percentage']);
                }

                if ($data['type'] === Discount::SELECTION && $data['is_active'] === true) {
                    $this->addDiscountToSelectedProduct($discount, $data['selection']);
                }
            });
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    private function calculatePercentage($percentage, $price)
    {
        $percentage_price = ($percentage / 100) * $price;
        $discount_price = $price - $percentage_price;

        return $discount_price;
    }

    private function getDiscountOfPlanDurations($decode, $percentage)
    {
        $updated_duration = collect($decode)->map(function ($duration) use ($percentage) {
            $discount_price = $this->calculatePercentage($percentage, $duration['price']);
            $duration = [
                'days' => $duration['days'],
                'pdf_url' => $duration['pdf_url'],
                'price' => $duration['price'],
                'discount_price' => $percentage != 0 ? $discount_price : 0,
            ];

            return $duration;
        });

        return $updated_duration->all();
    }

    public function addDiscountToAllProduct($percentage)
    {
        try {
            DB::table('products')->where('is_active', true)
                ->lazyById()->each(function ($product) use ($percentage) {
                    $discount_price = $this->calculatePercentage($percentage, $product->price);
                    DB::table('products')
                        ->where('id', $product->id)
                        ->update(['discount' => $percentage != 0 ? $discount_price : 0]);
                });
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function addDiscountToAllPlanType($percentage)
    {
        try {
            DB::table('plan_types')->where('is_active', true)
                ->lazyById()->each(function ($plan_type) use ($percentage) {
                    $decode = json_decode($plan_type->duration, true);
                    $updated_duration = $this->getDiscountOfPlanDurations($decode, $percentage);
                    DB::table('plan_types')
                        ->where('id', $plan_type->id)
                        ->update(['duration' => $updated_duration]);
                });
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function addDiscountToSelectedProduct($discount, $discount_data)
    {
        DB::transaction(function () use ($discount, $discount_data) {
            $discount->productOnDiscount()->createMany($discount_data);

            collect($discount_data)->each(function ($products) {
                if (Arr::exists($products, 'product_id')) {
                    $product = Product::where('id', $products['product_id'])->first();
                    $discount_price = $this->calculatePercentage($products['percentage'], $product->price);
                    $product->update([
                        'discount' => $discount_price,
                    ]);
                }

                if (Arr::exists($products, 'plan_type_id')) {
                    $plan_type = PlanType::where('id', $products['plan_type_id'])->first();
                    $updated_duration = $this->getDiscountOfPlanDurations($plan_type->duration, $products['percentage']);
                    $plan_type->update([
                        'duration' => $updated_duration,
                    ]);
                }
            });
        });
    }
}
