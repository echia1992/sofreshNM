<?php

namespace App\Http\Controllers\Admin\SubAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubAdmin\SubAdminFormRequest;
use App\Http\Requests\SubAdmin\UpdateSubAdminRequest;
use App\Http\Resources\SubAdminResource;
use App\Models\User;
use App\Services\SubAdmin\SubAdminService;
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

    function getAllSubAdmins(Request $request){
        $sub_admins = $this->subAdminService->getAllSubAdmins($request->input('is_active'));
        
        if($sub_admins->isEmpty()){
            return Response::notFoundResponse("No SubAdmins Data");
        }
        return Response::successResponse("SubAdmin fetched", SubAdminResource::collection($sub_admins));
    }

    function getSingleSubAdmin(User $user){
        return Response::successResponse("SubAdmin Found", new SubAdminResource($user));
    }

    function updateSubAdmin($id, UpdateSubAdminRequest $request){
        $updated_sub_admin = $this->storeService->updateSubAdmin($id, $request->validated());
        return Response::successResponse("SubAdmin Updated", new SubAdminResource($updated_sub_admin));
    }



    
}
