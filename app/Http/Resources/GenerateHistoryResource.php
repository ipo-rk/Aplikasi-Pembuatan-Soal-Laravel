<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GenerateHistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'icon' => $this->icon ?? '📝',
            'judul' => $this->judul,
            'meta' => $this->meta,
            'mapel' => $this->mapel,
            'kelas' => $this->kelas,
            'kurikulum' => $this->kurikulum,
            'level' => $this->level,
            'topik' => $this->topik,
            'jenis_soal' => $this->jenis_soal ?? [],
            'bahasa' => $this->bahasa ?? 'id',
            'jml_soal' => $this->jml_soal ?? 0,
            // FIX: soal_data selalu dikembalikan — app.js butuh ini
            // untuk loadHistoryToGenerator() dan bukaHistory()
            'soal_data' => $this->soal_data ?? [],
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}