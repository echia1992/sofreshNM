<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        try {
            $data = $request->validate([
                'name' => ['bail', 'required', 'max:256'],
                'email' => ['bail', 'required', 'email:filter', 'unique:users'],
                'phone_no' => ['bail', 'required', 'digits:11', 'unique:users'],
                'address' => ['bail', 'required', 'max:256'],
                'password' => ['bail', 'required', Password::default()],
            ]);

            $user = User::create(array_merge(
                $data, ['role' => 'user']
            ));

            $token = $user->createToken($user->email)->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'New User Created',
                'user' => $user,
                'token' => $token,
            ]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
