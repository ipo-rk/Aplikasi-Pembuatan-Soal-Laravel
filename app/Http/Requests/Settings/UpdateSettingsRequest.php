<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'bahasa' => ['nullable', 'in:id,en'],
            'theme' => ['nullable', 'in:light,dark'],
            'bahasa_soal_default' => ['nullable', 'in:id,en'],
            'kurikulum_default' => ['nullable', 'in:Kurikulum Merdeka,K13 Revisi,Keduanya'],
            'auto_penjelasan' => ['nullable', 'boolean'],
            'default_jumlah' => ['nullable', 'integer', 'in:5,10,15,20'],
            'auto_save_bank' => ['nullable', 'boolean'],
            'notif_email' => ['nullable', 'boolean'],
            'notif_push' => ['nullable', 'boolean'],
            'notif_tips' => ['nullable', 'boolean'],
            'two_fa' => ['nullable', 'boolean'],
        ];
    }
}