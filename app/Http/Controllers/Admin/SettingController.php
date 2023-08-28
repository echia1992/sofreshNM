<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Contact\ContactFormRequest;
use App\Http\Requests\Admin\Discount\DiscountFormRequest;
use App\Http\Requests\Admin\FreeDelivery\FreeDeliveryFormRequest;
use App\Http\Requests\Admin\Slider\SliderFormRequest;
use App\Http\Requests\Admin\Sticker\AddStickerRequest;
use App\Http\Resources\Admin\ContactResource;
use App\Http\Resources\Admin\DiscountResource;
use App\Http\Resources\Admin\FreeDeliveryResource;
use App\Http\Resources\Admin\SliderResource;
use App\Http\Resources\Admin\StickerResource;
use App\Models\DeliveryPointOnFreeDelivery;
use App\Models\Discount;
use App\Models\FreeDelivery;
use App\Models\PlanType;
use App\Models\Product;
use App\Models\ProductOnDiscount;
use App\Models\Slider;
use App\Models\Sticker;
use App\Services\Admin\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    private $settingService;
    public function __construct(SettingService $settingService) {
        $this->settingService = $settingService;
    }

    public function allStickers(Request $request) {
        return StickerResource::collection(Sticker::paginateData($request));
    }

    public function addSticker(AddStickerRequest $request, Sticker $sticker) {
        $add_sticker = $this->settingService->addSticker($request->validated(), $sticker);
        return Response::createdResponse('Sticker Added', new StickerResource($add_sticker));
    }

    public function getSticker(Sticker $sticker) {
        return new StickerResource($sticker);
    }

    public function addSlider(SliderFormRequest $request) {
        $add_slider = $this->settingService->addSlider($request->validated());
        return Response::createdResponse('New Slider Added', new SliderResource($add_slider));
    }

    public function allSliders(Request $request) {
        return SliderResource::collection(Slider::paginateData($request));
    }

    public function getSlider(Slider $slider) {
        return new SliderResource($slider);
    }

    public function addWebsiteContact(ContactFormRequest $request) {
        $add_web_contact = $this->settingService->addWebsiteContact($request->validated());
        return Response::createdResponse('Contact Data Addedd', new ContactResource($add_web_contact));
    }

    public function getWebsiteContact() {
        $get_web_contact = $this->settingService->getWebsiteContact();
        return new ContactResource($get_web_contact);
    }

    public function addFreeDelivery(FreeDeliveryFormRequest $request) {
        $free_delivery = $this->settingService->addFreeDelivery($request->validated());
        return response()->json([
            "status" => true,
            "message" => "Free Delivery Created"
        ]);
    }

    public function toggleDeliveryPointFreeDeliveryStatus(Request $request){
        $validated = $request->validate([
            "delivery_points_on_free_delivery_ids" => ["bail", "required", "array"],
            "delivery_points_on_free_delivery_ids.*" => [
                "bail", 
                "required", 
                Rule::exists(DeliveryPointOnFreeDelivery::class, 'id')
            ]
        ]);

        DeliveryPointOnFreeDelivery::whereIn('id', $validated['delivery_points_on_free_delivery_ids'])->get()
        ->each(function($deliveryPointOnFreeDelivery){
            $deliveryPointOnFreeDelivery->update(['is_active' => !$deliveryPointOnFreeDelivery->is_active]);
        });
        return response()->json([
            "status" => true,
            "message" => "Status Updated"
        ]);
    }

    public function getFreeDelivery(Request $request) {
        $free_delivery = FreeDelivery::withCount('deliveryPointsOnFreeDelivery')->paginateData($request);
        return FreeDeliveryResource::collection($free_delivery);
    }

    public function getSingleFreeDelivery(FreeDelivery $freeDelivery) {
        return FreeDeliveryResource::make($freeDelivery->load(['deliveryPointsOnFreeDelivery.deliveryPoint']));
    }

    public function addOrUpdateDiscount(Discount $discount, DiscountFormRequest $request) {
        $discount = $this->settingService->addOrUpdateDiscount($request->validated(), $discount);
        return Response::createdResponse('Discount added', $discount);
    }

    public function getDiscounts(Request $request) {
        $discount =  Discount::with([
            'productOnDiscounts' => [
                'product:id,name',
                'planType:id,name'
            ]
        ])->paginateData($request);
        return DiscountResource::collection($discount);
    }

    public function getDiscount(Discount $discount) {          
        return DiscountResource::make($discount->load([
            'productOnDiscounts' => [
                'product:id,name',
                'planType:id,name'
            ]
        ]));
    }

    function toggleProductDiscountStatus(Discount $discount, ProductOnDiscount $productOnDiscount){
        $productOnDiscount->update(['is_active' => !$productOnDiscount]);
        return response()->json([
            "status" => true,
            "message" => "Status Changed"
        ]);
    }

    function productPlanTypes(){
        $products = Product::select(['id', 'name'])->where('is_active', true)->get();
        $plan_types = PlanType::select(['id', 'name'])->where('is_active', true)->get();
        return [
            "products" => $products,
            'plan_types' => $plan_types
        ];
    }
}
