<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Generator\GenerateSoalRequest;
use App\Http\Resources\GenerateHistoryResource;
use App\Models\BankSoal;
use App\Models\GenerateHistory;
use App\Services\SoalGeneratorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GeneratorController extends Controller
{
    public function __construct(private SoalGeneratorService $generator)
    {
    }

    /**
     * POST /api/generator/generate
     */
    public function generate(GenerateSoalRequest $request): JsonResponse
    {
        $config = $request->validated();
        $config['lang'] = $config['lang'] ?? 'id';

        $soalData = $this->generator->generate($config);

        /** @var \App\Models\User $user */
        $user = $request->user();
        $topik = $config['topik'] ?? ($config['mapel'] ?? 'Soal Baru');
        $icons = ['📝', '📚', '🔬', '📐', '🌍', '🎨', '🔭', '💡'];

        $history = GenerateHistory::create([
            'user_id' => $user->id,
            'icon' => $icons[array_rand($icons)],
            'judul' => $topik . ' — ' . now()->format('d/m/Y'),
            'meta' => now()->format('d M Y, H:i'),
            'mapel' => $config['mapel'] ?? null,
            'kelas' => $config['kelas'] ?? null,
            'kurikulum' => $config['kurikulum'],
            'level' => $config['level'],
            'topik' => $topik,
            'jenis_soal' => $config['jenis'],
            'bahasa' => $config['lang'],
            'jml_soal' => count($soalData),
            'soal_data' => $soalData,
        ]);

        $user->increment('total_soal_dibuat', count($soalData));

        $settings = $user->settings;
        if ($settings?->auto_save_bank) {
            $this->simpanSemuaKeBank($user->id, $soalData, $config);
        }

        $user->userNotifications()->create([
            'title' => count($soalData) . ' soal berhasil di-generate!',
            'body' => ($config['mapel'] ?? 'Umum') . ' · ' . $config['level'] . ' · ' . now()->format('H:i'),
            'type' => 'generate_complete',
            'data' => ['history_id' => $history->id, 'jml' => count($soalData)],
        ]);

        return response()->json([
            'message' => count($soalData) . ' soal berhasil di-generate.',
            'soal' => $soalData,
            'history' => new GenerateHistoryResource($history),
            'auto_saved' => $settings?->auto_save_bank ?? false,
        ]);
    }

    /**
     * POST /api/generator/regenerate
     */
    public function regenerate(Request $request): JsonResponse
    {
        $request->validate([
            'jenis' => 'required|in:Pilihan Ganda,Benar/Salah,Isian Singkat,Esai Pendek',
            'level' => 'required|in:Mudah,Sedang,Sulit',
            'topik' => 'nullable|string|max:200',
            'mapel' => 'nullable|string|max:60',
            'kelas' => 'nullable|string|max:30',
            'kurikulum' => 'nullable|string',
            'lang' => 'nullable|in:id,en',
        ]);

        $soalData = $this->generator->generate([
            'jenis' => [$request->jenis],
            'level' => $request->level,
            'topik' => $request->topik,
            'mapel' => $request->mapel,
            'kelas' => $request->kelas,
            'kurikulum' => $request->kurikulum ?? 'Kurikulum Merdeka',
            'jumlah' => 1,
            'lang' => $request->input('lang', 'id'),
        ]);

        return response()->json([
            'message' => 'Soal berhasil di-regenerate.',
            'soal' => $soalData[0] ?? null,
        ]);
    }

    // ── Private Helper ────────────────────────────────────────────────────────

    /**
     * Simpan soal ke bank — gunakan firstOrCreate agar tidak ada duplikat
     * jika auto_save_bank aktif bersamaan dengan user klik "Simpan Semua ke Bank" manual.
     */
    private function simpanSemuaKeBank(int $userId, array $soalData, array $config): void
    {
        foreach ($soalData as $soal) {
            BankSoal::firstOrCreate(
                // Kunci unik: user + pertanyaan
                [
                    'user_id' => $userId,
                    'pertanyaan' => $soal['pertanyaan'],
                ],
                // Data yang diisi jika belum ada
                [
                    'jenis' => $soal['jenis'],
                    'level' => $soal['level'],
                    'opsi' => $soal['opsi'] ?? null,
                    'jawaban_idx' => $soal['jawaban_idx'] ?? null,
                    'jawaban' => $soal['jawaban'] ?? '',
                    'penjelasan' => $soal['penjelasan'] ?? '',
                    'mapel' => $config['mapel'] ?? 'Umum',
                    'kelas' => $config['kelas'] ?? 'VII (Tujuh)',
                    'kurikulum' => $config['kurikulum'] ?? 'Kurikulum Merdeka',
                    'color' => $soal['color'] ?? '#c8401a',
                    'sumber' => 'ai_generated',
                    'topik' => $config['topik'] ?? null,
                ]
            );
        }
    }
}