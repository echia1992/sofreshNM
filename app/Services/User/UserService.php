<?php


namespace App\Services\User;

use App\Models\User;
use Illuminate\Http\Request;

class UserService {

    function __construct(User $user)
    {
        $this->user = $user;
    }

    function getAllUsers(Request $request, $role){
        return $this->user->query()
        ->when($request->is_active, fn($query) => $query->where('is_active', $request->boolean('is_active')))
        ->when($role, fn($query) => $query->where('role', $role))
        ->orderBy('created_at', 'desc')
        ->get();
    }


    function addUser($data) {
        try {
            return $this->user->create($data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function updateUser(){

    }

}