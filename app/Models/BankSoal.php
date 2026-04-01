<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankSoal extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'pertanyaan',
        'jenis',
        'level',
        'opsi',
        'jawaban_idx',
        'jawaban',
        'penjelasan',
        'mapel',
        'kelas',
        'kurikulum',
        'color',
        'sumber',
        'topik',
    ];

    protected function casts(): array
    {
        return [
            'opsi' => 'array',
            'jawaban_idx' => 'integer',
        ];
    }

    // ── RELATIONS ──

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ── SCOPES ──

    public function scopeByMapel($query, string $mapel)
    {
        return $query->where('mapel', $mapel);
    }

    public function scopeByJenis($query, string $jenis)
    {
        return $query->where('jenis', $jenis);
    }

    public function scopeByLevel($query, string $level)
    {
        return $query->where('level', $level);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where('pertanyaan', 'like', "%{$keyword}%");
    }
}