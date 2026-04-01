<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GenerateHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'icon',
        'judul',
        'meta',
        'mapel',
        'kelas',
        'kurikulum',
        'level',
        'topik',
        'jenis_soal',
        'bahasa',
        'jml_soal',
        'soal_data',
    ];

    protected function casts(): array
    {
        return [
            'jenis_soal' => 'array',
            'soal_data' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}