<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;

/// [MODUL 5 - JWT] Autentikasi berbasis token JWT (paket tymon/jwt-auth, guard "api")
/// register & login = public, me & logout = wajib token (lihat routes/api.php)
class AuthController extends Controller
{
    /// [MODUL 5 - JWT] POST /api/auth/register -> 201, validasi di RegisterRequest (422 jika gagal)
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'password' => $request->password,                       // otomatis di-hash oleh cast 'hashed' di Model User
            'role'     => $request->input('role', User::ROLE_USER), /// [MODUL 5 - ROLE] default role = user
        ]);

        return response()->json([
            'message' => 'User registered successfully',
            'user'    => $this->profile($user->refresh()),
        ], 201);
    }

    /// [MODUL 5 - JWT] POST /api/auth/login -> 200 + token, 401 jika email/password salah
    public function login(LoginRequest $request)
    {
        $token = auth('api')->attempt($request->only('email', 'password')); // cek ke database, jika cocok dibuatkan token JWT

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
            'expires_in' => auth('api')->factory()->getTTL() * 60, // masa berlaku dalam detik (JWT_TTL menit x 60)
        ]);
    }

    /// [MODUL 5 - JWT] GET /api/me -> profil pemilik token (dipakai frontend untuk cek sesi & role terbaru)
    public function me()
    {
        return response()->json([
            'user' => $this->profile(auth('api')->user()),
        ]);
    }

    /// [MODUL 5 - JWT] POST /api/auth/logout -> token dimasukkan ke blacklist, tidak bisa dipakai lagi
    public function logout()
    {
        auth('api')->logout();

        return response()->json([
            'message' => 'Successfully logged out',
        ]);
    }

    // format profil yang sama untuk register, login, dan me (UserResource + email)
    private function profile(User $user): array
    {
        return array_merge((new UserResource($user))->resolve(), [
            'email' => $user->email,
        ]);
    }
}
