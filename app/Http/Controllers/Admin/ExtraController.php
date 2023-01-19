<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Extra\UpdateExtraToStoreProductRequest;
use Illuminate\Http\Request;
// use App\Services\Admin\ProductService;
use App\Http\Requests\Extra\ExtraRequest;
use App\Http\Requests\Extra\UpdateExtraRequest;
use App\Http\Requests\Extra\UpdateExtraToProductRequest;
use Illuminate\Support\Facades\Response;
use App\Http\Resources\Admin\ExtraResource;
use App\Http\Resources\Admin\GenericPivotResource;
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

    // function getExtras(Extra $extra, Request $request)
    // {
    //     $get_extras = $this->extraService->getExtraByProduct($extra, $request['is_active']);
    //     return Response::successResponse('Product Extras', ExtraResource::collection($get_extras));
    // }

    function getAllExtra(Request $request){
        return ExtraResource::collection(Extra::paginateData($request));
    }

    function getExtra(Extra $extra){
        try {
            return new ExtraResource($extra);
        } catch (\Throwable $th) {
            return Response::serverErrorResponse("Something went wrong");
        }
    }

    function updateExtraProductToStore(Extra $extra, UpdateExtraToStoreProductRequest $request){
        $updated_product = $this->extraService->updateExtraProductToStore(
            $extra, 
            $request->validated()
        );
        // return $updated_store;
        return Response::successResponse("Extra Updated To Store", GenericPivotResource::collection($updated_product));
    }

    function updateExtra(UpdateExtraRequest $request, Extra $extra){
        try {
            $extra->update($request->validated());
            return Response::successResponse("Extra Updated", new ExtraResource($extra));
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
