<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;



class AuthController extends Controller
{
    
    public function register(RegisterRequest $request) 
    {
        $user = User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'password' => $request->password,                       
            'role'     => $request->input('role', User::ROLE_USER), 
        ]);

        return response()->json([
            'message' => 'User registered successfully',
            'user'    => $this->profile($user->refresh()),
        ], 201);
    }

    
    public function login(LoginRequest $request)
    {
        $token = auth('api')->attempt($request->only('email', 'password')); /// A1

        if (! $token) {
            return response()->json([
                'message' => 'Invalid email or password',
            ], 401);
        }

        $user = auth('api')->user();

        return response()->json([
            'message'    => 'Login successfully',
            'user'       => $this->profile($user),
            'token'      => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60, 
        ]);
    }

    
    public function me()
    {
        return response()->json([
            'user' => $this->profile(auth('api')->user()),
        ]);
    }

   
    public function logout()
    {
        auth('api')->logout();

        return response()->json([
            'message' => 'Successfully logged out',
        ]);
    }

    
    private function profile(User $user): array
    {
        return array_merge((new UserResource($user))->resolve(), [
            'email' => $user->email,
        ]);
    }
}
