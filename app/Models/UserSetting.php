<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bahasa',
        'theme',
        'bahasa_soal_default',
        'kurikulum_default',
        'auto_penjelasan',
        'default_jumlah',
        'auto_save_bank',
        'notif_email',
        'notif_push',
        'notif_tips',
        'two_fa',
    ];

    protected function casts(): array
    {
        return [
            'auto_penjelasan' => 'boolean',
            'auto_save_bank' => 'boolean',
            'notif_email' => 'boolean',
            'notif_push' => 'boolean',
            'notif_tips' => 'boolean',
            'two_fa' => 'boolean',
            'default_jumlah' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}