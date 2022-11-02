<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use App\Services\Admin\ProductService;
use App\Http\Requests\Product\ExtraRequest;
use Illuminate\Support\Facades\Response;
use App\Http\Resources\Admin\ExtraResource;
use App\Services\Admin\ExtraService;
use App\Models\Extra;
use App\Models\Product;

class ExtraController extends Controller
{

    protected $extraService;

    public function __construct(ExtraService $extraService)
    {
        $this->extraService = $extraService;
    }

    function createExtra (ExtraRequest $request)
    {
        $new_extra = $this->extraService->addExtra($request->validated());
        return Response::createdResponse('New extra created', new ExtraResource($new_extra));
    }

    function getExtras(Product $product, Request $request)
    {
        $get_extras = $this->extraService->getExtraByProduct($product, $request['is_active']);
        return Response::successResponse('Product Extras', ExtraResource::collection($get_extras));
    }
}
