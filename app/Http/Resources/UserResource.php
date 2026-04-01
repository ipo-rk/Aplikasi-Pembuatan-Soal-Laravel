<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'username' => $this->username,
            'nip' => $this->nip,
            'email' => $this->email,
            'hp' => $this->hp,
            'jabatan' => $this->jabatan,
            'gender' => $this->gender,
            'pengalaman' => $this->pengalaman,
            'bio' => $this->bio,
            'avatar' => $this->avatar,
            // FIX: app.js membaca user.avatarEmoji (camelCase) — tambah alias
            'avatar_emoji' => $this->avatar_emoji,
            'avatarEmoji' => $this->avatar_emoji,
            'mapel' => $this->mapel ?? [],
            'kelas' => $this->kelas ?? [],
            'kurikulum' => $this->kurikulum,
            'total_soal_dibuat' => $this->total_soal_dibuat ?? 0,
            'bank_soal_count' => $this->whenLoaded('bankSoals', fn() => $this->bankSoals->count()),
            'unread_notif_count' => $this->unread_notif_count ?? 0,
            'last_login_at' => $this->last_login_at?->toIso8601String(),
            'email_verified_at' => $this->email_verified_at?->toIso8601String(),
            'created_at' => $this->created_at->toIso8601String(),
            // FIX: settings dikembalikan sebagai camelCase agar langsung bisa
            // di-spread ke this.settings di app.js tanpa konversi tambahan
            'settings' => new UserSettingResource($this->whenLoaded('settings')),
        ];
    }
}