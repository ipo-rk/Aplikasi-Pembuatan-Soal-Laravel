<?php

namespace Database\Seeders;

use App\Models\GenerateHistory;
use App\Models\User;
use Illuminate\Database\Seeder;

class GenerateHistorySeeder extends Seeder
{
    public function run(): void
    {
        $userMath = User::where('email', 'math@bethani.sch.id')->first();
        $userIpa = User::where('email', 'ipa@bethani.sch.id')->first();

        if (!$userMath) {
            $this->command->warn('UserSeeder harus dijalankan terlebih dahulu.');
            return;
        }

        $riwayatMath = [
            [
                'icon' => '📐',
                'judul' => 'Pecahan — ' . now()->subDays(2)->format('d/m/Y'),
                'meta' => now()->subDays(2)->format('d M Y, H:i'),
                'mapel' => 'Matematika',
                'kelas' => 'VII (Tujuh)',
                'kurikulum' => 'Kurikulum Merdeka',
                'level' => 'Sedang',
                'topik' => 'Pecahan',
                'jenis_soal' => ['Pilihan Ganda', 'Isian Singkat'],
                'bahasa' => 'id',
                'jml_soal' => 10,
            ],
            [
                'icon' => '📝',
                'judul' => 'Bilangan Bulat — ' . now()->subDays(5)->format('d/m/Y'),
                'meta' => now()->subDays(5)->format('d M Y, H:i'),
                'mapel' => 'Matematika',
                'kelas' => 'VII (Tujuh)',
                'kurikulum' => 'Kurikulum Merdeka',
                'level' => 'Mudah',
                'topik' => 'Bilangan Bulat',
                'jenis_soal' => ['Pilihan Ganda'],
                'bahasa' => 'id',
                'jml_soal' => 15,
            ],
        ];

        foreach ($riwayatMath as $riwayat) {
            GenerateHistory::create(array_merge($riwayat, ['user_id' => $userMath->id]));
        }

        if ($userIpa) {
            GenerateHistory::create([
                'user_id' => $userIpa->id,
                'icon' => '🔬',
                'judul' => 'Fotosintesis — ' . now()->subDay()->format('d/m/Y'),
                'meta' => now()->subDay()->format('d M Y, H:i'),
                'mapel' => 'IPA (Sains)',
                'kelas' => 'VII (Tujuh)',
                'kurikulum' => 'K13 Revisi',
                'level' => 'Mudah',
                'topik' => 'Fotosintesis',
                'jenis_soal' => ['Pilihan Ganda', 'Benar/Salah'],
                'bahasa' => 'id',
                'jml_soal' => 10,
            ]);
        }

        // Riwayat acak untuk user lain
        User::whereNotIn('email', ['math@bethani.sch.id', 'ipa@bethani.sch.id'])
            ->take(5)->get()
            ->each(fn(User $user) => GenerateHistory::factory(3)->create(['user_id' => $user->id]));

        $this->command->info('✅ Riwayat generate berhasil di-seed.');
    }
}