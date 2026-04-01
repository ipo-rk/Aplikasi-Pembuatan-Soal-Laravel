<?php

namespace App\Http\Requests\Generator;

use Illuminate\Foundation\Http\FormRequest;

class GenerateSoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mapel' => ['nullable', 'string', 'max:60'],
            'kelas' => ['nullable', 'string', 'max:30'],
            // FIX: hapus 'Keduanya' — blade hanya punya dua opsi ini
            'kurikulum' => ['nullable', 'in:Kurikulum Merdeka,K13 Revisi'],
            'jenis' => ['required', 'array', 'min:1'],
            'jenis.*' => ['in:Pilihan Ganda,Benar/Salah,Isian Singkat,Esai Pendek'],
            'level' => ['required', 'in:Mudah,Sedang,Sulit'],
            // FIX: max 30 → 100
            'jumlah' => ['required', 'integer', 'min:5', 'max:100'],
            'topik' => ['nullable', 'string', 'max:200'],
            'materi' => ['nullable', 'string', 'max:10000'],
            'lang' => ['nullable', 'in:id,en'],
        ];
    }

    public function messages(): array
    {
        return [
            'jenis.required' => 'Pilih minimal 1 jenis soal.',
            'level.required' => 'Level kesulitan wajib dipilih.',
            'jumlah.required' => 'Jumlah soal wajib diisi.',
            'jumlah.min' => 'Jumlah soal minimal 5.',
            'jumlah.max' => 'Jumlah soal maksimal 100.',
            'kurikulum.in' => 'Kurikulum tidak valid.',
        ];
    }
}