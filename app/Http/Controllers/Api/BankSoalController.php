<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BankSoal\StoreBankSoalRequest;
use App\Http\Requests\BankSoal\UpdateBankSoalRequest;
use App\Http\Resources\BankSoalResource;
use App\Models\BankSoal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BankSoalController extends Controller
{
    // ── GET /api/bank-soal ───────────────────────────────────────────────────
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = $request->user()->bankSoals()->latest();

        if ($request->filled('search'))
            $query->search($request->search);
        if ($request->filled('mapel'))
            $query->byMapel($request->mapel);
        if ($request->filled('jenis'))
            $query->byJenis($request->jenis);
        if ($request->filled('level'))
            $query->byLevel($request->level);
        if ($request->filled('kelas'))
            $query->where('kelas', $request->kelas);

        $perPage = min($request->integer('per_page', 20), 200);

        return BankSoalResource::collection($query->paginate($perPage));
    }

    // ── POST /api/bank-soal (single) ─────────────────────────────────────────
    public function store(StoreBankSoalRequest $request): JsonResponse
    {
        $data = $request->validated();

        $exists = $request->user()->bankSoals()
            ->where('pertanyaan', $data['pertanyaan'])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Soal dengan pertanyaan yang sama sudah ada di bank.',
            ], 409);
        }

        $soal = $request->user()->bankSoals()->create(array_merge($data, [
            'sumber' => 'manual',
            'color' => $data['color'] ?? '#c8401a',
        ]));

        return response()->json([
            'message' => 'Soal berhasil ditambahkan ke bank.',
            'soal' => new BankSoalResource($soal),
        ], 201);
    }

    // ── GET /api/bank-soal/{id} ──────────────────────────────────────────────
    public function show(Request $request, BankSoal $bankSoal): JsonResponse
    {
        $this->authorizeOwner($request, $bankSoal);

        return response()->json(['soal' => new BankSoalResource($bankSoal)]);
    }

    // ── PUT /api/bank-soal/{id} ──────────────────────────────────────────────
    public function update(UpdateBankSoalRequest $request, BankSoal $bankSoal): JsonResponse
    {
        $this->authorizeOwner($request, $bankSoal);
        $bankSoal->update($request->validated());

        return response()->json([
            'message' => 'Soal berhasil diperbarui.',
            'soal' => new BankSoalResource($bankSoal->fresh()),
        ]);
    }

    // ── DELETE /api/bank-soal/{id} ───────────────────────────────────────────
    public function destroy(Request $request, BankSoal $bankSoal): JsonResponse
    {
        $this->authorizeOwner($request, $bankSoal);
        $bankSoal->delete();

        return response()->json(['message' => 'Soal berhasil dihapus.']);
    }

    // ── DELETE /api/bank-soal/all ────────────────────────────────────────────
    public function destroyAll(Request $request): JsonResponse
    {
        $count = $request->user()->bankSoals()->count();
        $request->user()->bankSoals()->delete();

        return response()->json([
            'message' => "{$count} soal berhasil dihapus dari bank.",
        ]);
    }

    // ── POST /api/bank-soal/bulk ─────────────────────────────────────────────
    // Payload dari app.js simpanSemuaKeBankSoal():
    // { soals: [...], mapel, kelas, kurikulum, topik }
    public function bulkStore(Request $request): JsonResponse
    {
        // FIX 1: max:30 → max:100 (konsisten dengan slider & GenerateSoalRequest)
        $validated = $request->validate([
            'soals' => ['required', 'array', 'min:1', 'max:100'],
            'soals.*.pertanyaan' => ['required', 'string', 'min:5', 'max:2000'],
            'soals.*.jenis' => ['required', 'in:Pilihan Ganda,Benar/Salah,Isian Singkat,Esai Pendek'],
            'soals.*.level' => ['required', 'in:Mudah,Sedang,Sulit'],
            'soals.*.opsi' => ['nullable', 'array', 'max:4'],
            'soals.*.opsi.*' => ['nullable', 'string', 'max:500'],
            'soals.*.jawaban_idx' => ['nullable', 'integer', 'min:0', 'max:3'],
            'soals.*.jawaban' => ['nullable', 'string', 'max:2000'],
            'soals.*.penjelasan' => ['nullable', 'string', 'max:3000'],
            'mapel' => ['nullable', 'string', 'max:60'],
            'kelas' => ['nullable', 'string', 'max:30'],
            'kurikulum' => ['nullable', 'in:Kurikulum Merdeka,K13 Revisi'],
            'topik' => ['nullable', 'string', 'max:120'],
        ]);

        $userId = $request->user()->id;
        $mapel = $validated['mapel'] ?? 'Umum';
        $kelas = $validated['kelas'] ?? 'VII (Tujuh)';
        $kurikulum = $validated['kurikulum'] ?? 'Kurikulum Merdeka';
        $topik = $validated['topik'] ?? null;
        $now = now();

        // FIX 2: cek duplikat dalam 1 query, bukan N query di dalam loop
        $existingSet = BankSoal::where('user_id', $userId)
            ->whereIn('pertanyaan', array_column($validated['soals'], 'pertanyaan'))
            ->pluck('pertanyaan')
            ->flip(); // → ['teks pertanyaan' => index] untuk O(1) lookup

        $toInsert = [];
        $skipped = 0;

        foreach ($validated['soals'] as $soal) {
            if (isset($existingSet[$soal['pertanyaan']])) {
                $skipped++;
                continue;
            }

            $toInsert[] = [
                'user_id' => $userId,
                'pertanyaan' => $soal['pertanyaan'],
                'jenis' => $soal['jenis'],
                'level' => $soal['level'],
                // FIX 3: json_encode opsi — insert() tidak memanggil Model cast
                'opsi' => isset($soal['opsi']) && is_array($soal['opsi'])
                    ? json_encode($soal['opsi'])
                    : null,
                'jawaban_idx' => $soal['jawaban_idx'] ?? null,
                'jawaban' => $soal['jawaban'] ?? '',
                'penjelasan' => $soal['penjelasan'] ?? '',
                'mapel' => $mapel,
                'kelas' => $kelas,
                'kurikulum' => $kurikulum,
                'color' => $soal['color'] ?? '#c8401a',
                'sumber' => 'ai_generated',
                'topik' => $topik,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // FIX 4: bulk insert (chunk 50) jauh lebih cepat dari loop create()
        $added = 0;
        foreach (array_chunk($toInsert, 50) as $chunk) {
            BankSoal::insert($chunk);
            $added += count($chunk);
        }

        if ($added > 0) {
            $request->user()->userNotifications()->create([
                'title' => "{$added} soal disimpan ke Bank Soal",
                'body' => "{$mapel} · " . $now->format('H:i'),
                'type' => 'bank_saved',
                'data' => ['added' => $added, 'skipped' => $skipped],
            ]);
        }

        return response()->json([
            'message' => "{$added} soal ditambahkan, {$skipped} soal dilewati (duplikat).",
            'added' => $added,
            'skipped' => $skipped,
        ]);
    }

    // ── GET /api/bank-soal/export ────────────────────────────────────────────
    public function export(Request $request): JsonResponse
    {
        $soals = $request->user()->bankSoals()->get();

        return response()->json([
            'exported_at' => now()->toIso8601String(),
            'total' => $soals->count(),
            'soals' => BankSoalResource::collection($soals),
        ]);
    }

    // ── Private ──────────────────────────────────────────────────────────────
    private function authorizeOwner(Request $request, BankSoal $bankSoal): void
    {
        if ($bankSoal->user_id !== $request->user()->id) {
            abort(403, 'Tidak memiliki akses ke soal ini.');
        }
    }
}