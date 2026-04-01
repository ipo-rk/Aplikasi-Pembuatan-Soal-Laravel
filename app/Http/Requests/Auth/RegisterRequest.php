<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // Step 1: Data Pribadi
            'nama' => ['required', 'string', 'max:100'],
            'nip' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'unique:users,email'],
            'hp' => ['required', 'string', 'max:20'],
            'jabatan' => ['nullable', 'string', 'in:Guru Tetap (PNS/PPPK),Guru Honorer,Guru GTT,Kepala Sekolah,Waka Kurikulum'],
            'gender' => ['nullable', 'in:L,P'],
            'avatar' => ['nullable', 'string', 'max:50'],
            'avatar_emoji' => ['nullable', 'string', 'max:10'],

            // Step 2: Akun
            'username' => ['required', 'string', 'min:3', 'max:50', 'unique:users,username', 'regex:/^[a-z0-9.]+$/'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'pin' => ['nullable', 'digits_between:4,6'],

            // Step 3: Mengajar
            'mapel' => ['required', 'array', 'min:1'],
            'mapel.*' => ['string'],
            'kelas' => ['nullable', 'array'],
            'kelas.*' => ['string'],
            'kurikulum' => ['nullable', 'in:Kurikulum Merdeka,K13 Revisi,Keduanya'],
            'pengalaman' => ['nullable', 'string'],
            'bio' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'hp.required' => 'No. HP wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'username.regex' => 'Username hanya boleh mengandung huruf kecil, angka, dan titik.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'mapel.required' => 'Pilih minimal 1 mata pelajaran.',
            'mapel.min' => 'Pilih minimal 1 mata pelajaran.',
        ];
    }
}