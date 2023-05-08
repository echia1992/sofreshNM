<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Requests\User\UserFormRequest;
use App\Http\Resources\Admin\SubAdminResource;
use App\Http\Resources\Admin\UserResource;
use App\Mail\WelcomeSubAdminMessage;
use App\Models\User;
use App\Services\Admin\SubAdminService;
use App\Services\User\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;

class SubAdminController extends Controller
{
    function __construct(
        SubAdminService $subAdminService,
        UserService $userService
    )
    {
        $this->subAdminService = $subAdminService;
        $this->userService = $userService;
    }

    function getAllSubAdmin(Request $request){
        $sub_admins = $this->userService->getAllUsers($request, Constants::SUB_ADMIN);
        return SubAdminResource::collection($sub_admins);
    }

    function getSingleSubAdmin(User $user){
        $user = $user->subAdmin($user->id)->first();
        if(is_null($user)) {
            return Response::notFoundResponse("Not a sub admin");
        }
        return Response::successResponse("SubAdmin Found", new SubAdminResource($user));
    }

    function addSubAdmin(UserFormRequest $request, User $user){
        $sub_admin = $this->subAdminService->addSubAdmin($request->validated(), $user);
        return  Response::createdResponse(
            "New SubAdmin Added",
            new SubAdminResource($sub_admin)
        );
    }

    // function updateSubAdmin(UpdateUserRequest $request, User $user){
    //     $user = $user->subAdmin($user->id)->first();
    //     if(is_null($user)) {
    //         return Response::notFoundResponse("Not a sub admin");
    //     }

    //     $sub_admin = $this->subAdminService->updateSubAdmin(
    //         $request->validated(),
    //         $user
    //     );
    //     return  Response::successResponse(
    //         "Data Updated",
    //         new SubAdminResource($sub_admin)
    //     );
    // }






}
