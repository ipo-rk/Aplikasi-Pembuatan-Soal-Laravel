<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * GET /api/profile
     */
    public function show(Request $request): JsonResponse
    {
        $user = $request->user()->load(['settings', 'bankSoals']);

        return response()->json(['user' => new UserResource($user)]);
    }

    /**
     * PUT /api/profile
     */
    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $user->update($request->validated());

        return response()->json([
            'message' => 'Profil berhasil disimpan.',
            'user' => new UserResource($user->fresh()->load('settings')),
        ]);
    }

    /**
     * GET /api/profile/stats
     * Statistik ringkasan profil
     */
    public function stats(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'total_soal_dibuat' => $user->total_soal_dibuat,
            'bank_soal_count' => $user->bankSoals()->count(),
            'history_count' => $user->generateHistories()->count(),
            'notif_unread' => $user->userNotifications()->unread()->count(),
        ]);
    }
}