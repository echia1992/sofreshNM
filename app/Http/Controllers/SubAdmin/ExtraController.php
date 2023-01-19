<?php

namespace App\Http\Controllers\SubAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Extra\UpdateExtraToStoreProductRequest;
use App\Http\Resources\Admin\ExtraResource as AdminExtraResource;
use App\Http\Resources\SubAdmin\ExtraResource;
use App\Models\Extra;
use App\Services\SubAdmin\ExtraService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ExtraController extends Controller
{
    public function __construct(ExtraService $extraService){
        $this->extraService = $extraService;
    }

    function updateExtraToStoreProduct(UpdateExtraToStoreProductRequest $request, Extra $extra)
    {
        return 'hello';
        $update_extra_product_to_store = $this->extraService->updateExtraToStoreProduct($request->validated(), $extra);
        return $update_extra_product_to_store;
        return Response::successResponse(
            "Product Updated",
            AdminExtraResource::collection($update_extra_product_to_store)
        );
    }

    function getStoreProductExtras(Request $request){
        $store_products = $this->extraService->getStoreProductExtras($request->input('is_active'));
        return AdminExtraResource::collection($store_products);
    }
}
