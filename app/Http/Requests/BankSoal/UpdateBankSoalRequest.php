<?php

namespace App\Http\Requests\BankSoal;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBankSoalRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'pertanyaan' => ['sometimes', 'required', 'string', 'min:10'],
            'jenis' => ['sometimes', 'required', 'in:Pilihan Ganda,Benar/Salah,Isian Singkat,Esai Pendek'],
            'level' => ['sometimes', 'required', 'in:Mudah,Sedang,Sulit'],
            'mapel' => ['sometimes', 'required', 'string', 'max:60'],
            'kelas' => ['sometimes', 'required', 'string', 'max:20'],
            'kurikulum' => ['nullable', 'in:Kurikulum Merdeka,K13 Revisi,Keduanya'],
            'opsi' => ['nullable', 'array', 'size:4'],
            'opsi.*' => ['string'],
            'jawaban_idx' => ['nullable', 'integer', 'min:0', 'max:3'],
            'jawaban' => ['nullable', 'string'],
            'penjelasan' => ['nullable', 'string'],
        ];
    }
}