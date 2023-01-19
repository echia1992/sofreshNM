<?php

namespace App\Http\Controllers\SubAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Extra\UpdateExtraToStoreProductRequest;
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
        // return Response::successResponse(
        //     "Product Updated",
        //     ExtraResource::collection($update_product_to_store)
        // );
    }
}
