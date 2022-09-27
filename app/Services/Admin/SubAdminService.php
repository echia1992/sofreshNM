<?php

namespace App\Services\Admin;

use App\Constants\Constants;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SubAdminService {

    public function __construct(User $user, Request $request){
        $this->user = $user;
        $this->request = $request;
    }

    function addSubAdmin(array $data): User {
        try {
            $data = array_merge(
                $data, 
                [
                    "password" => "password",
                    "role" => Constants::SUB_ADMIN
                ]
            );
            $sub_admin = $this->user->create($data);
            return $sub_admin;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function updateSubAdmin($user, $data): User{
        try {
            $update_user = $user->update($data);
            return $user;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

}