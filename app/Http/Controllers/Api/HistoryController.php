<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GenerateHistoryResource;
use App\Models\GenerateHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class HistoryController extends Controller
{
    /**
     * GET /api/history
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $histories = $request->user()
            ->generateHistories()
            ->paginate($request->integer('per_page', 20));

        return GenerateHistoryResource::collection($histories);
    }

    /**
     * GET /api/history/{id}
     */
    public function show(Request $request, GenerateHistory $history): JsonResponse
    {
        $this->authorizeOwner($request, $history);

        return response()->json([
            'history' => new GenerateHistoryResource($history),
        ]);
    }

    /**
     * DELETE /api/history/{id}
     */
    public function destroy(Request $request, GenerateHistory $history): JsonResponse
    {
        $this->authorizeOwner($request, $history);
        $history->delete();

        return response()->json(['message' => 'Riwayat berhasil dihapus.']);
    }

    /**
     * DELETE /api/history  — hapus semua riwayat
     */
    public function destroyAll(Request $request): JsonResponse
    {
        $count = $request->user()->generateHistories()->count();
        $request->user()->generateHistories()->delete();

        return response()->json([
            'message' => "{$count} riwayat generate berhasil dihapus.",
        ]);
    }

    private function authorizeOwner(Request $request, GenerateHistory $history): void
    {
        if ($history->user_id !== $request->user()->id) {
            abort(403, 'Tidak memiliki akses ke riwayat ini.');
        }
    }
}