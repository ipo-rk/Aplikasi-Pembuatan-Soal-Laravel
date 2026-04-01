<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * GET /api/notifications
     */
    public function index(Request $request): JsonResponse
    {
        $notifs = $request->user()
            ->userNotifications()
            ->paginate($request->integer('per_page', 20));

        return response()->json([
            'notifications' => NotificationResource::collection($notifs),
            'unread_count' => $request->user()->userNotifications()->unread()->count(),
        ]);
    }

    /**
     * PATCH /api/notifications/{id}/read
     */
    public function markRead(Request $request, UserNotification $notification): JsonResponse
    {
        if ($notification->user_id !== $request->user()->id) {
            abort(403);
        }
        $notification->update(['is_read' => true]);

        return response()->json([
            'message' => 'Notifikasi ditandai sudah dibaca.',
            'unread_count' => $request->user()->userNotifications()->unread()->count(),
        ]);
    }

    /**
     * POST /api/notifications/mark-all-read
     */
    public function markAllRead(Request $request): JsonResponse
    {
        $count = $request->user()->userNotifications()->unread()->count();
        $request->user()->userNotifications()->unread()->update(['is_read' => true]);

        return response()->json([
            'message' => "{$count} notifikasi ditandai sudah dibaca.",
            'unread_count' => 0,
        ]);
    }

    /**
     * DELETE /api/notifications/clear
     */
    public function clear(Request $request): JsonResponse
    {
        $request->user()->userNotifications()->delete();

        return response()->json(['message' => 'Semua notifikasi dihapus.']);
    }
}