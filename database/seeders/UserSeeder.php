<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ── Demo Guru Matematika (sesuai akun demo frontend) ──
        $math = User::factory()->demoMath()->create();
        $math->settings()->updateOrCreate(['user_id' => $math->id], [
            'kurikulum_default' => 'Kurikulum Merdeka',
            'default_jumlah' => 10,
            'auto_penjelasan' => true,
            'theme' => 'light',
        ]);

        $this->command->info("✅ Demo Guru Matematika: math@bethani.sch.id / demo123");

        // ── Demo Guru IPA ──
        $ipa = User::factory()->demoIpa()->create();
        $ipa->settings()->updateOrCreate(['user_id' => $ipa->id], [
            'kurikulum_default' => 'K13 Revisi',
            'default_jumlah' => 15,
            'auto_penjelasan' => true,
            'theme' => 'light',
        ]);

        $this->command->info("✅ Demo Guru IPA     : ipa@bethani.sch.id / demo123");

        // ── Admin ──
        $admin = User::factory()->admin()->create();
        $admin->settings()->updateOrCreate(['user_id' => $admin->id], []);

        $this->command->info("✅ Admin             : admin@bethani.sch.id / admin123");

        // ── Guru tambahan (fake data) ──
        for ($i = 1; $i <= 7; $i++) {
            try {
                $user = User::factory()->create();
                if (!$user->settings) {
                    $user->settings()->create([]);
                }
            } catch (\Exception $e) {
                // skip jika duplikat username
            }
        }

        $this->command->info("✅ Guru tambahan dibuat.");
    }
}