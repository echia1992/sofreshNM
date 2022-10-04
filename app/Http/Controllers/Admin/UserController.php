<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserFormRequest;
use App\Http\Resources\Admin\UserResource;
use App\Models\User;
use App\Services\User\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class UserController extends Controller
{
    function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    function getAllUsers(Request $request){

        $users = User::query()
        ->when($request->is_active, fn($query) => $query->where('is_active', $request->boolean('is_active')))
        ->when($request->role, fn($query) => $query->where('role', $request->role))
        ->orderBy('created_at', 'desc')
        ->get();

        return UserResource::collection($users);
    }


    function addUser(UserFormRequest $request) {
        return $this->userService->addUser($request);
    }

}
