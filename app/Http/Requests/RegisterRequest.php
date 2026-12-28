<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// [MODUL 5 - JWT] Validasi POST /api/auth/register
// Kalau ada aturan yang dilanggar -> otomatis 422 sebelum AuthController jalan.

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'max:50', 'unique:users,username'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            /// [MODUL 5 - ROLE] role boleh dipilih saat daftar, hanya "user" atau "creator" line 27
            'role'     => ['sometimes', Rule::in([User::ROLE_USER, User::ROLE_CREATOR])],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'Nama wajib diisi',
            'username.required'    => 'Username wajib diisi',
            'username.alpha_dash'  => 'Username hanya boleh huruf, angka, - dan _',
            'username.unique'      => 'Username sudah dipakai',
            'email.required'       => 'Email wajib diisi',
            'email.email'          => 'Format email tidak valid',
            'email.unique'         => 'Email sudah terdaftar',
            'password.required'    => 'Password wajib diisi',
            'password.min'         => 'Password minimal 8 karakter',
            'role.in'              => 'Role harus "user" atau "creator"',
        ];
    }
}
