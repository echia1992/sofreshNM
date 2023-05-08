<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Extra\ExtraRequest;
use App\Http\Requests\Extra\UpdateExtraRequest;
// use App\Services\Admin\ProductService;
use App\Http\Requests\Extra\UpdateExtraToStoreProductRequest;
use App\Http\Resources\Admin\ExtraResource;
use App\Http\Resources\Admin\GenericPivotResource;
use App\Models\Extra;
use App\Services\Admin\ExtraService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ExtraController extends Controller
{
    protected $extraService;

    public function __construct(ExtraService $extraService)
    {
        $this->extraService = $extraService;
    }

    public function createExtra(ExtraRequest $request)
    {
        $new_extra = $this->extraService->addExtra($request->validated());

        return  new ExtraResource($new_extra);
    }

    public function getAllExtra(Request $request)
    {
        return ExtraResource::collection(Extra::paginateData($request));
    }

    public function getExtra(Extra $extra)
    {
        try {
            return new ExtraResource($extra);
        } catch (\Throwable $th) {
            return Response::serverErrorResponse('Something went wrong');
        }
    }

    public function updateExtraProductToStore(Extra $extra, UpdateExtraToStoreProductRequest $request)
    {
        $updated_product = $this->extraService->updateExtraProductToStore(
            $extra,
            $request->validated()
        );

        return Response::successResponse('Extra Updated To Store', GenericPivotResource::collection($updated_product));
    }

    public function updateExtra(UpdateExtraRequest $request, Extra $extra)
    {
        try {
            $extra->update($request->validated());

            return Response::successResponse('Extra Updated', new ExtraResource($extra));
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
