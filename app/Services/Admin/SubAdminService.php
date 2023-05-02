<?php

namespace App\Services\Admin;

use App\Constants\Constants;
use App\Mail\WelcomeSubAdminMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SubAdminService {

    private $user;
    public function __construct(){
        $this->user = new User();
    }

    function addSubAdmin(array $data, User $user): User {
        try {
            $password = Str::random(10);
            $data = array_merge(
                $data,
                [
                    "password" => $password,
                    "role" => Constants::SUB_ADMIN
                ]
            );
            $sub_admin = $this->user->updateOrCreate(
                [
                    'id' => $user?->id
                ],
                $data
            );
            if(!$user->id){
                Mail::to($data['email'])->later(now()->addSecond(10),new WelcomeSubAdminMessage($sub_admin, $password));
            }
            return $sub_admin;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function updateSubAdmin($data, $user): User{
        try {
            $user->update($data);
            return $user;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

}
