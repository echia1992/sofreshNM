<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SubAdmin\SubAdminFormRequest;
use App\Http\Requests\Admin\SubAdmin\UpdateSubAdminRequest;
use App\Http\Resources\Admin\SubAdminResource;
use App\Models\User;
use App\Services\Admin\SubAdminService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class SubAdminController extends Controller
{
    function __construct(SubAdminService $subAdminService)
    {
        $this->subAdminService = $subAdminService;
    }

    function addSubAdmin(SubAdminFormRequest $request){
        $new_sub_admin = $this->subAdminService->addSubAdmin($request->validated());
        return Response::createdResponse("New Sub-admin Added", new SubAdminResource($new_sub_admin));
    }

    function getSingleSubAdmin(User $user){
        return Response::successResponse("SubAdmin Found", new SubAdminResource($user));
    }

    function updateSubAdmin(UpdateSubAdminRequest $request, User $user){
        $updated_sub_admin = $this->subAdminService->updateSubAdmin($user, $request->validated());
        return Response::successResponse("SubAdmin Updated", new SubAdminResource($updated_sub_admin));
    }



    
}
