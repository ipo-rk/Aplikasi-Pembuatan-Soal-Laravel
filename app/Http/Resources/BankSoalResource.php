<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BankSoalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'pertanyaan' => $this->pertanyaan,
            'jenis' => $this->jenis,
            'level' => $this->level,
            'opsi' => $this->opsi,
            'jawaban_idx' => $this->jawaban_idx,
            'jawaban' => $this->jawaban,
            'penjelasan' => $this->penjelasan,
            'mapel' => $this->mapel,
            'kelas' => $this->kelas,
            'kurikulum' => $this->kurikulum,
            'color' => $this->color,
            'sumber' => $this->sumber,
            'topik' => $this->topik,
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}