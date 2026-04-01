<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'nama',
        'username',
        'nip',
        'email',
        'hp',
        'password',
        'pin',
        'jabatan',
        'gender',
        'pengalaman',
        'bio',
        'avatar',
        'avatar_emoji',
        'mapel',
        'kelas',
        'kurikulum',
        'total_soal_dibuat',
        'last_login_at',
        'last_login_ip',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'pin',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'mapel' => 'array',
            'kelas' => 'array',
            'is_active' => 'boolean',
        ];
    }

    // ── RELATIONS ──

    public function settings(): HasOne
    {
        return $this->hasOne(UserSetting::class);
    }

    public function bankSoals(): HasMany
    {
        return $this->hasMany(BankSoal::class);
    }

    public function generateHistories(): HasMany
    {
        return $this->hasMany(GenerateHistory::class)->latest();
    }

    public function userNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class)->latest();
    }

    // ── ACCESSORS ──

    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->nama ?? '');
        return strtoupper(
            collect($words)->take(2)->map(fn($w) => $w[0] ?? '')->implode('')
        );
    }

    public function getUnreadNotifCountAttribute(): int
    {
        return $this->userNotifications()->where('is_read', false)->count();
    }

    // ── BOOT ──

    protected static function booted(): void
    {
        static::created(function (User $user) {
            // Buat settings default saat user baru dibuat
            $user->settings()->create([]);

            // Kirim notifikasi selamat datang
            $user->userNotifications()->create([
                'title' => 'Selamat datang di SoalAI!',
                'body' => 'Mulai generate soal berkualitas dengan AI sekarang.',
                'type' => 'welcome',
            ]);
        });
    }
}