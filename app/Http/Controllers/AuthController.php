<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;

// [MODUL 5 - JWT] 4 endpoint wajib: register, login, logout, me

class AuthController extends Controller
{
    /// [MODUL 5 - JWT] POST /api/auth/register -> buat akun baru (201) line 15 - 29
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'password' => $request->password,                       // di-hash otomatis oleh cast 'hashed'
            'role'     => $request->input('role', User::ROLE_USER), // default "user"
        ]);

        return response()->json([
            'message' => 'User registered successfully',
            'user'    => $this->profile($user->refresh()),
        ], 201);
    }

    /// [MODUL 5 - JWT] POST /api/auth/login -> cek email+password, kalau cocok buat token line 32 - 51
    public function login(LoginRequest $request)
    {
        $token = auth('api')->attempt($request->only('email', 'password'));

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
            'expires_in' => auth('api')->factory()->getTTL() * 60, // detik (default 60 menit)
        ]);
    }

    /// [MODUL 5 - JWT] GET /api/me -> siapa pemilik token ini? line 54 - 59
    public function me()
    {
        return response()->json([
            'user' => $this->profile(auth('api')->user()),
        ]);
    }

    /// [MODUL 5 - JWT] POST /api/auth/logout -> token dimasukkan blacklist, tidak bisa dipakai lagi line 62 - 69
    public function logout()
    {
        auth('api')->logout();

        return response()->json([
            'message' => 'Successfully logged out',
        ]);
    }

    // Data profil = UserResource + email (email hanya ditampilkan ke pemilik akun)
    private function profile(User $user): array
    {
        return array_merge((new UserResource($user))->resolve(), [
            'email' => $user->email,
        ]);
    }
}
