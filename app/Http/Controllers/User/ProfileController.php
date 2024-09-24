<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\ChangePasswordRequest;
use App\Http\Resources\Admin\UserResource;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    function profile(){
        return UserResource::make(auth()->user());
    }
    
    function updatePassword(ChangePasswordRequest $request){
        return tap(auth()->user())->update([
            'password' => $request->validated()['new_password']
        ]);
    }
}
