<?php


namespace App\Services\User;

use App\Models\User;
use Illuminate\Http\Request;

class UserService {

    private $user;
    function __construct()
    {
        $this->user = new User();
    }

    function getAllUsers(Request $request, $role){
        return $this->user->query()
        ->when($request->is_active, fn($query) => $query->where('is_active', $request->boolean('is_active')))
        ->when($role, fn($query) => $query->where('role', $role))
        ->latest()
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