<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserFormRequest;
use App\Http\Resources\Admin\UserResource;
use App\Models\User;
use App\Services\User\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private $userService;

    public function __construct(UserService $userService) {
        $this->userService = $userService;
    }

    public function getAllUsers(Request $request) {
        $users = User::query()->where('role', Constants::USER)->withCount('orders')
        ->when($request->is_active, fn ($query) => $query->where('is_active', $request->boolean('is_active')))
        ->latest()
        ->paginate(10);

        return UserResource::collection($users);
    }

    public function addUser(UserFormRequest $request) {
        return $this->userService->addUser($request);
    }


    public function show(User $user){
        return UserResource::make($user->loadCount('orders'));
    }

    function update(UserFormRequest $request, User $user){
        $user->update($request->validated());
        return response()->json([
            "status" => true,
            "message" => "Profile Updated"
        ]);
    }
}
