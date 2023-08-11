<?php

namespace App\Http\Controllers\SubAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Extra\UpdateExtraToStoreProductRequest;
use App\Http\Resources\Admin\ExtraResource as AdminExtraResource;
use App\Models\Extra;
use App\Services\SubAdmin\ExtraService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ExtraController extends Controller
{
    private $extraService;
    
    public function __construct(ExtraService $extraService) {
        $this->extraService = $extraService;
    }

    public function updateExtraToStoreProduct(UpdateExtraToStoreProductRequest $request, Extra $extra) {
        $update_extra_product_to_store = $this->extraService->updateExtraToStoreProduct($request->validated(), $extra);
        // return $update_extra_product_to_store;
        return Response::successResponse(
            'Extra Updated To Store Product',
            AdminExtraResource::collection($update_extra_product_to_store)
        );
    }

    public function getStoreProductExtras(Request $request) {
        $product_extras = $this->extraService->getStoreProductExtras($request->input('is_active'));

        return AdminExtraResource::collection($product_extras);
    }
}
