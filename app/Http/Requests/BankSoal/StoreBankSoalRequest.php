<?php

namespace App\Http\Requests\BankSoal;

use Illuminate\Foundation\Http\FormRequest;

class StoreBankSoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // FIX: deteksi apakah ini request BULK (ada key 'soals')
        // atau request SINGLE (ada key 'pertanyaan')
        if ($this->has('soals')) {
            return $this->bulkRules();
        }

        return $this->singleRules();
    }

    // ── Rules untuk POST /bank-soal (single) ────────────────────────────────
    private function singleRules(): array
    {
        return [
            'pertanyaan' => ['required', 'string', 'max:2000'],
            'jenis' => ['required', 'in:Pilihan Ganda,Benar/Salah,Isian Singkat,Esai Pendek'],
            'level' => ['nullable', 'in:Mudah,Sedang,Sulit'],
            'mapel' => ['nullable', 'string', 'max:60'],
            'kelas' => ['nullable', 'string', 'max:30'],
            'kurikulum' => ['nullable', 'in:Kurikulum Merdeka,K13 Revisi'],
            'opsi' => ['nullable', 'array', 'max:4'],
            'opsi.*' => ['nullable', 'string', 'max:500'],
            'jawaban_idx' => ['nullable', 'integer', 'min:0', 'max:3'],
            'jawaban' => ['nullable', 'string', 'max:2000'],
            'penjelasan' => ['nullable', 'string', 'max:3000'],
        ];
    }

    // ── Rules untuk POST /bank-soal/bulk ────────────────────────────────────
    private function bulkRules(): array
    {
        return [
            'soals' => ['required', 'array', 'min:1', 'max:100'],
            'soals.*.pertanyaan' => ['required', 'string', 'max:2000'],
            'soals.*.jenis' => ['required', 'in:Pilihan Ganda,Benar/Salah,Isian Singkat,Esai Pendek'],
            'soals.*.level' => ['nullable', 'in:Mudah,Sedang,Sulit'],
            'soals.*.mapel' => ['nullable', 'string', 'max:60'],
            'soals.*.kelas' => ['nullable', 'string', 'max:30'],
            'soals.*.kurikulum' => ['nullable', 'in:Kurikulum Merdeka,K13 Revisi'],
            'soals.*.opsi' => ['nullable', 'array', 'max:4'],
            'soals.*.opsi.*' => ['nullable', 'string', 'max:500'],
            'soals.*.jawaban_idx' => ['nullable', 'integer', 'min:0', 'max:3'],
            'soals.*.jawaban' => ['nullable', 'string', 'max:2000'],
            'soals.*.penjelasan' => ['nullable', 'string', 'max:3000'],
            // top-level context fields (optional)
            'mapel' => ['nullable', 'string', 'max:60'],
            'kelas' => ['nullable', 'string', 'max:30'],
            'kurikulum' => ['nullable', 'in:Kurikulum Merdeka,K13 Revisi'],
            'topik' => ['nullable', 'string', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'soals.required' => 'Data soal wajib diisi.',
            'soals.min' => 'Minimal 1 soal harus dikirim.',
            'soals.max' => 'Maksimal 100 soal per sekali simpan.',
            'soals.*.pertanyaan.required' => 'Teks pertanyaan wajib diisi.',
            'soals.*.jenis.required' => 'Jenis soal wajib diisi.',
            'soals.*.jenis.in' => 'Jenis soal tidak valid.',
            'pertanyaan.required' => 'Teks pertanyaan wajib diisi.',
            'jenis.required' => 'Jenis soal wajib diisi.',
        ];
    }
}