<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\UpdateSettingsRequest;
use App\Http\Resources\UserSettingResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * GET /api/settings
     */
    public function show(Request $request): JsonResponse
    {
        $settings = $request->user()->settings ?? $request->user()->settings()->create([]);

        return response()->json(['settings' => new UserSettingResource($settings)]);
    }

    /**
     * PUT /api/settings
     * Update satu atau lebih field pengaturan
     */
    public function update(UpdateSettingsRequest $request): JsonResponse
    {
        $user = $request->user();
        $settings = $user->settings ?? $user->settings()->create([]);

        $settings->update(array_filter($request->validated(), fn($v) => $v !== null));

        return response()->json([
            'message' => 'Pengaturan berhasil disimpan.',
            'settings' => new UserSettingResource($settings->fresh()),
        ]);
    }

    /**
     * POST /api/settings/reset
     * Reset ke default
     */
    public function reset(Request $request): JsonResponse
    {
        $user = $request->user();
        $settings = $user->settings ?? $user->settings()->create([]);

        $settings->update([
            'bahasa' => 'id',
            'theme' => 'light',
            'bahasa_soal_default' => 'id',
            'kurikulum_default' => 'Kurikulum Merdeka',
            'auto_penjelasan' => true,
            'default_jumlah' => 10,
            'auto_save_bank' => false,
            'notif_email' => true,
            'notif_push' => true,
            'notif_tips' => false,
            'two_fa' => false,
        ]);

        return response()->json([
            'message' => 'Pengaturan berhasil direset ke default.',
            'settings' => new UserSettingResource($settings->fresh()),
        ]);
    }
}