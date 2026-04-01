<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * UserSettingResource
 *
 * PENTING: Semua key harus camelCase agar langsung bisa di-spread
 * ke this.settings di app.js tanpa konversi tambahan.
 *
 * app.js settings object:
 *   theme, bahasa, bahasaSoalDefault, kurikulumDefault, defaultJumlah,
 *   autoPenjelasan, autoSaveBank, notifEmail, notifPush, notifTips, twoFa
 */
class UserSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // $this->resource bisa null jika settings belum dibuat
        if (!$this->resource) {
            return $this->defaults();
        }

        return [
            'theme' => $this->theme ?? 'light',
            'bahasa' => $this->bahasa ?? 'id',
            // FIX: camelCase — app.js membaca settings.bahasaSoalDefault
            'bahasaSoalDefault' => $this->bahasa_soal_default ?? 'id',
            // FIX: camelCase — app.js membaca settings.kurikulumDefault
            'kurikulumDefault' => $this->kurikulum_default ?? 'Kurikulum Merdeka',
            // FIX: camelCase — app.js membaca settings.defaultJumlah
            'defaultJumlah' => $this->default_jumlah ?? 10,
            // FIX: camelCase — app.js membaca settings.autoPenjelasan
            'autoPenjelasan' => (bool) ($this->auto_penjelasan ?? true),
            // FIX: camelCase — app.js membaca settings.autoSaveBank
            'autoSaveBank' => (bool) ($this->auto_save_bank ?? false),
            // FIX: camelCase — app.js membaca settings.notifEmail
            'notifEmail' => (bool) ($this->notif_email ?? true),
            // FIX: camelCase — app.js membaca settings.notifPush
            'notifPush' => (bool) ($this->notif_push ?? false),
            // FIX: camelCase — app.js membaca settings.notifTips
            'notifTips' => (bool) ($this->notif_tips ?? true),
            // FIX: camelCase — app.js membaca settings.twoFa
            'twoFa' => (bool) ($this->two_fa ?? false),
        ];
    }

    private function defaults(): array
    {
        return [
            'theme' => 'light',
            'bahasa' => 'id',
            'bahasaSoalDefault' => 'id',
            'kurikulumDefault' => 'Kurikulum Merdeka',
            'defaultJumlah' => 10,
            'autoPenjelasan' => true,
            'autoSaveBank' => false,
            'notifEmail' => true,
            'notifPush' => false,
            'notifTips' => true,
            'twoFa' => false,
        ];
    }
}