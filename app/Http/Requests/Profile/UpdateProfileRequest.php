<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'nip' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', Rule::unique('users')->ignore(auth()->id())],
            'hp' => ['nullable', 'string', 'max:20'],
            'jabatan' => ['nullable', 'string'],
            'gender' => ['nullable', 'in:L,P'],
            'pengalaman' => ['nullable', 'string'],
            'bio' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'string', 'max:50'],
            'avatar_emoji' => ['nullable', 'string', 'max:10'],
            'mapel' => ['nullable', 'array'],
            'mapel.*' => ['string'],
            'kelas' => ['nullable', 'array'],
            'kelas.*' => ['string'],
            'kurikulum' => ['nullable', 'in:Kurikulum Merdeka,K13 Revisi,Keduanya'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama tidak boleh kosong.',
            'email.required' => 'Email tidak boleh kosong.',
            'email.unique' => 'Email sudah digunakan akun lain.',
        ];
    }
}