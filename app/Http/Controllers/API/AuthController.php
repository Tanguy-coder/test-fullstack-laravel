<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;

class AuthController extends BaseApiController
{
    public function login(Request $request){
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => [''],
        ]);

        if (!auth()->attempt($credentials)) {
            return $this->errorResponse('Invalid Credentials',401);
        }

        $user = auth()->user();
        $token = $user->createToken('api-token')->plainTextToken;

        return $this->successResponse(
            [
                'user' => $user,
                'token' => $token,
            ],
            'Logged in successfully'
        );
    }

    public function logout(){
        auth()->user()->tokens()->delete();
        return $this->successResponse([],'Logged out successfully');
    }
}
