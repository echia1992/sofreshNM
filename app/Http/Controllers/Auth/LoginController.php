<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rules\Password;

class LoginController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request) {
        $credentials = $request->validate([
            'email' => ['bail', 'required', 'email', 'max:256'],
            'password' => ['bail', 'required', Password::default()],
        ]);

        try {
            if (! Auth::attempt($credentials)) {
                return Response::unauthenticatedResponse();
            }
            $user = Auth::user();
            $token = $user->createToken($user->email)->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login Successful',
                'user' => $user->load('store'),
                'token' => $token,
            ]);
        } catch (\Throwable $th) {
            return Response::serverErrorResponse();
        }
    }
}
