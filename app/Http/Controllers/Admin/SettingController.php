<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Slider\SliderFormRequest;
use App\Http\Requests\Sticker\AddStickerRequest;
use App\Http\Resources\Admin\SliderResource;
use App\Http\Resources\Admin\StickerResource;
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

    function addSticker(AddStickerRequest $request){
        $add_sticker = $this->settingService->addSticker($request->validated());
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

    
}
