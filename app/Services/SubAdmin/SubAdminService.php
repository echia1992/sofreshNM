<?php

namespace App\Services\SubAdmin;

use App\Constants\Roles;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class SubAdminService {

    public function __construct(User $user, Role $role){
        $this->user = $user;
        $this->role = $role;
    }

    function addSubAdmin(array $data): User {
        try {
            $data = array_merge($data, ["password" => "password"]);
            $sub_admin = $this->user->create($data);
            $sub_admin_role = $this->role->whereName(Roles::SUB_ADMIN)->first();
            $sub_admin->assignRole($sub_admin_role);
            return $sub_admin;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getAllSubAdmins(?bool $status = false): User{
        try {
            $query = $this->user->query();
            if(is_null($status)){
                return $query->role('sub-admin')->get();
            }
            return $query->role('sub-admin')->where('is_active', $status)->get();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getSubAdmin($id): User{
        try {
            return $this->user->where('slug', $id)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function updateSubAdmin($id, $data): User{
        try {
            $sub_admin = $this->user->where('id', $id)->first();
            $sub_admin->update($data);
            return $sub_admin;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    


}