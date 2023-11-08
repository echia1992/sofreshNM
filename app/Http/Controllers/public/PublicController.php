<?php

namespace App\Http\Controllers\public;

use App\Enums\ReviewTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\ComplainFormRequest;
use App\Http\Resources\Admin\ProductResource;
use App\Http\Resources\Admin\SliderResource;
use App\Http\Resources\Admin\StickerResource;
use App\Http\Resources\GenericNamedResource;
use App\Http\Resources\Plan\PlanResource;
use App\Models\Category;
use App\Models\FreeDelivery;
use App\Models\Plan;
use App\Models\Product;
use App\Models\Store;
use App\Services\Admin\DeliveryPointService;
use App\Services\Admin\PlanService;
use App\Services\Admin\SettingService;
use App\Services\public\PublicService;
use App\Services\public\StoreService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PublicController extends Controller
{
    private $settingService; 
    private $storeService; 
    private $planService;
    private $publicService;
    private $category;
    private $deliveryPointService;

    public function __construct(
        SettingService $settingService,
        StoreService $storeService,
        PlanService $planService,
        PublicService $publicService,
        Category $category,
        DeliveryPointService $deliveryPointService
    ) {
        $this->settingService = $settingService;
        $this->storeService = $storeService;
        $this->planService = $planService;
        $this->publicService = $publicService;
        $this->category = $category;
        $this->deliveryPointService = $deliveryPointService;
    }

    public function displayCollection($query, $request) {

        $query->where('is_active', true)
        ->with('reviews', function($q){
            $q->where('review_status', ReviewTypeEnum::APPROVED->value);
        })
        ->when($request->slug, function ($query) use ($request) {
            $query->where('slug', $request->input('slug'));
        })->when($request->search, function ($query) use ($request) {
            $query->where('name', 'like', '%'.$request->search.'%');
        });
     
        return $query->inRandomOrder()->paginate($request->page_size ?? 10);
    }

    public function getSlider() {
        $slider = $this->settingService->getSlider();
        return new SliderResource($slider);
    }

    public function getSticker(Request $request) {
        $request->validate([
            'type' => [
                'required',
                Rule::in(['popup', 'sticker'])
            ]
        ]);
        $sticker = $this->settingService->getSticker($request);
        abort_if(!$sticker, 400, "There is no active $request->type");

        return StickerResource::make($sticker);
    }

    public function getActiveFreeDelivery(Request $request) {
        return FreeDelivery::where('is_active', true)
                            ->where('store_id', $request->get('store_id'))->first();
    }

    public function getStores() {
        $stores = $this->storeService->getAllActiveStore();
        return $stores;
    }

    public function getStoreProducts(Store $store) {
        return ProductResource::collection($store->getActiveProducts()->paginate(10));
    }

    public function getAllProducts(Request $request) {
        $query = Product::query();
        $result = $this->displayCollection($query, $request);
        return GenericNamedResource::collection($result);
    }

    public function getPlan(Request $request) {
        try {
            return Plan::select(['name', 'slug'])->where('is_active', true)
                    ->get();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getPlanType(Request $request, Plan $plan) {
        try {
            $response = Plan::where('slug', $plan->slug)->with(['planTypes' => function ($query) use ($request) {
                $this->displayCollection($query, $request);
            }])->get();

            return PlanResource::collection($response);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function addComplain(ComplainFormRequest $request) {
        $this->publicService->addComplain($request->validated());
        return response()->json([
            'status' => true,
            'message' => "{$request->subject} submitted"
        ]);
    }

    public function categories(Request $request) {
        try {
            if ($request->has('slug')) {
                $category = $this->category->where('slug', $request->slug)->first();

                return $category->load(['products' => function ($query) {
                    $query->where('is_active', true);
                }]);
            }

            return $this->category->inRandomOrder()->paginate($request->page_size ?? 10);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong',
            ]);
        }
    }

    public function getDeliveryPoint(Request $request) {
        $deliveryPoint = $this->deliveryPointService->getDeliveryPointByLatAndLon($request);
        return $deliveryPoint;
    }

    public function getFavoriteProducts(){
        return $this->publicService->favoriteProducts();
    }
}
