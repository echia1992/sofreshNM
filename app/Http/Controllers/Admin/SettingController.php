<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Contact\ContactFormRequest;
use App\Http\Requests\Admin\Discount\DiscountFormRequest;
use App\Http\Requests\Admin\FreeDelivery\FreeDeliveryFormRequest;
use App\Http\Requests\Admin\Slider\SliderFormRequest;
use App\Http\Requests\Admin\Sticker\AddStickerRequest;
use App\Http\Resources\Admin\ContactResource;
use App\Http\Resources\Admin\SliderResource;
use App\Http\Resources\Admin\StickerResource;
use App\Models\Contact;
use App\Models\Discount;
use App\Models\FreeDelivery;
use App\Models\Slider;
use App\Models\Sticker;
use App\Services\Admin\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class SettingController extends Controller
{
    function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    function allStickers(Request $request){
        return StickerResource::collection(Sticker::paginateData($request));
    }

    function addSticker(AddStickerRequest $request, Sticker $sticker){
        $add_sticker = $this->settingService->addSticker($request->validated(), $sticker);
        return Response::createdResponse("Sticker Added", new StickerResource($add_sticker));
    }

    function getSticker(Sticker $sticker){
        return new StickerResource($sticker);
    }

    function addSlider(SliderFormRequest $request) {
        $add_slider = $this->settingService->addSlider($request->validated());
        return Response::createdResponse("New Slider Added", new SliderResource($add_slider)) ;
    }

    function allSliders(Request $request){
        return SliderResource::collection(Slider::paginateData($request));
    }

    function getSlider(Slider $slider){
        return new SliderResource($slider);
    }

    function addWebsiteContact(ContactFormRequest $request) {
        $add_web_contact = $this->settingService->addWebsiteContact($request->validated());
        return Response::createdResponse("Contact Data Addedd", new ContactResource($add_web_contact));
    }

    function getWebsiteContact(){
        $get_web_contact = $this->settingService->getWebsiteContact();
        return new ContactResource($get_web_contact);
    }

    function addFreeDelivery(FreeDeliveryFormRequest $request){
        $free_delivery = $this->settingService->addFreeDelivery($request->validated());
        return Response::createdResponse("Free Delivery Added", $free_delivery);
    }

    function getFreeDelivery(Request $request){
        return FreeDelivery::paginateData($request);
    }

    function addDiscount(DiscountFormRequest $request){
        $discount = $this->settingService->addDiscount($request->validated());
        return Response::createdResponse("Discount added", $discount);
    }

    function getDiscount(Request $request){
        return  Discount::with('productOnDiscount')->paginateData($request);
    }
    

    
}
