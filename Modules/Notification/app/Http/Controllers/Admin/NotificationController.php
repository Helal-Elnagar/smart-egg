<?php

namespace Modules\Notification\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $notifications = \DB::table('notifications')
            ->where('notifiable_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('notification::notifications.index', compact('notifications'));
    }

    public function markAsRead(Request $request, string $id): JsonResponse
    {
        $notification = \DB::table('notifications')->where('id', $id)->first();

        if (! $notification) {
            return response()->json(['success' => false, 'message' => 'Notification not found'], 404);
        }

        \DB::table('notifications')
            ->where('id', $id)
            ->update(['read_at' => now()]);

        return response()->json(['success' => true, 'message' => 'Notification marked as read']);
    }

    public function markAllAsRead(): JsonResponse
    {
        \DB::table('notifications')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['success' => true, 'message' => 'All notifications marked as read']);
    }

    public function destroy(string $id): JsonResponse
    {
        $deleted = \DB::table('notifications')->where('id', $id)->delete();

        if (! $deleted) {
            return response()->json(['success' => false, 'message' => 'Notification not found'], 404);
        }

        return response()->json(['success' => true, 'message' => 'Notification deleted']);
    }

    public function stats(): JsonResponse
    {
        $total = \DB::table('notifications')->count();
        $unread = \DB::table('notifications')->whereNull('read_at')->count();
        $read = \DB::table('notifications')->whereNotNull('read_at')->count();

        $byType = \DB::table('notifications')
            ->select(\DB::raw('JSON_EXTRACT(data, "$.type") as type'), \DB::raw('COUNT(*) as count'))
            ->groupBy('type')
            ->get();

        return response()->json([
            'total' => $total,
            'unread' => $unread,
            'read' => $read,
            'by_type' => $byType,
        ]);
    }
}
