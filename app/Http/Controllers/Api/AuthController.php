<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserSetting;
use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // ── POST /api/auth/login ──────────────────────────────────────────────────
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        if (!$user->is_active) {
            return response()->json(['message' => 'Akun Anda tidak aktif.'], 403);
        }

        // Update last login
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        $token = $user->createToken('soalai-token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'token' => $token,
            'data' => [
                'user' => $this->userData($user),
                'token' => $token,
            ],
        ]);
    }

    // ── POST /api/auth/register ───────────────────────────────────────────────
    public function register(Request $request): JsonResponse
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'hp' => 'required|string|max:20',
            'username' => 'required|string|min:3|unique:users,username',
            'jabatan' => 'nullable|string',
            'gender' => 'nullable|in:L,P',
            'nip' => 'nullable|string|max:30',
            'pin' => 'nullable|digits_between:4,6',
            'mapel' => 'nullable|array',
            'kelas' => 'nullable|array',
            'kurikulum' => 'nullable|string',
            'pengalaman' => 'nullable|string',
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|string',
            'avatar_emoji' => 'nullable|string',
        ]);

        $user = User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => $request->password,        // ✅ cast 'hashed' di model yang handle
            'username' => $request->username,
            'hp' => $request->hp,
            'nip' => $request->nip,
            'jabatan' => $request->jabatan ?? 'Guru Honorer',
            'gender' => $request->gender ?? 'L',
            'pin' => $request->pin,             // ✅ biarkan null jika kosong
            'mapel' => $request->mapel ?? [],
            'kelas' => $request->kelas ?? [],
            'kurikulum' => $request->kurikulum ?? 'Kurikulum Merdeka',
            'pengalaman' => $request->pengalaman ?? '1 - 5 tahun', // ✅ pakai - biasa
            'bio' => $request->bio,
            'avatar' => $request->avatar ?? '#c8401a',
            'avatar_emoji' => $request->avatar_emoji ?? '👩‍🏫',       // ✅ emoji langsung
            'is_active' => true,
        ]);

        $token = $user->createToken('soalai-token')->plainTextToken;

        return response()->json([
            'message' => 'Registrasi berhasil',
            'token' => $token,
            'data' => [
                'user' => $this->userData($user),
                'token' => $token,
            ],
        ], 201);
    }

    // ── GET /api/auth/me ──────────────────────────────────────────────────────
    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load('settings');

        return response()->json([
            'data' => $this->userData($user),
        ]);
    }

    // ── POST /api/auth/logout ─────────────────────────────────────────────────
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil']);
    }

    // ── POST /api/auth/logout-all ─────────────────────────────────────────────
    public function logoutAll(Request $request): JsonResponse
    {
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'Semua sesi berhasil dihapus']);
    }

    // ── POST /api/auth/forgot-password ────────────────────────────────────────
    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|email']);

        // Kirim link reset (tidak expose apakah email ada atau tidak)
        Password::sendResetLink($request->only('email'));

        return response()->json([
            'message' => 'Jika email terdaftar, link reset telah dikirim.',
        ]);
    }

    // ── POST /api/auth/change-password ────────────────────────────────────────
    public function changePassword(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['Password lama salah.'],
            ]);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return response()->json(['message' => 'Password berhasil diubah']);
    }

    // ── Helper ────────────────────────────────────────────────────────────────
    private function userData(User $user): array
    {
        $settings = $user->settings ?? new UserSetting();

        return [
            'id' => $user->id,
            'nama' => $user->nama,
            'username' => $user->username,
            'email' => $user->email,
            'hp' => $user->hp,
            'nip' => $user->nip,
            'jabatan' => $user->jabatan,
            'gender' => $user->gender,
            'pengalaman' => $user->pengalaman,
            'bio' => $user->bio,
            'avatar' => $user->avatar,
            'avatarEmoji' => $user->avatar_emoji,
            'avatar_emoji' => $user->avatar_emoji,
            'mapel' => $user->mapel ?? [],
            'kelas' => $user->kelas ?? [],
            'kurikulum' => $user->kurikulum,
            'total_soal_dibuat' => $user->total_soal_dibuat ?? 0,
            'last_login_at' => $user->last_login_at,
            'settings' => [
                'theme' => $settings->theme ?? 'light',
                'bahasa' => $settings->bahasa ?? 'id',
                'bahasaSoalDefault' => $settings->bahasa_soal_default ?? 'id',
                'kurikulumDefault' => $settings->kurikulum_default ?? 'Kurikulum Merdeka',
                'defaultJumlah' => $settings->default_jumlah ?? 10,
                'autoPenjelasan' => $settings->auto_penjelasan ?? true,
                'autoSaveBank' => $settings->auto_save_bank ?? false,
                'notifEmail' => $settings->notif_email ?? true,
                'notifPush' => $settings->notif_push ?? false,
                'notifTips' => $settings->notif_tips ?? true,
                'twoFa' => $settings->two_fa ?? false,
            ],
        ];
    }
}