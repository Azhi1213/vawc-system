<?php
// File: app/Http/Controllers/NotificationController.php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class NotificationController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Display user notifications with stats
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // ✅ Ensure paginate() so we can use ->total() in Blade
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('limit', 20));

        // Calculate counts for the stats cards
        $todayCount = $user->notifications()
            ->whereDate('created_at', Carbon::today())
            ->count();

        $weekCount = $user->notifications()
            ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->count();

        if ($request->wantsJson()) {
            return response()->json([
                'notifications' => $notifications,
                'todayCount' => $todayCount,
                'weekCount' => $weekCount,
                'total' => $notifications->total(),
            ]);
        }

        return view('notifications.index', compact('notifications', 'todayCount', 'weekCount'));
    }

    /**
     * Mark a specific notification as read
     */
    public function markAsRead(Request $request, $id)
    {
        $notification = Notification::where('user_id', auth()->id())->findOrFail($id);
        $notification->markAsRead();

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Notification marked as read.');
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(Request $request)
    {
        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Delete a single notification
     */
    public function destroy(Request $request, $id)
    {
        Notification::where('user_id', auth()->id())->where('id', $id)->delete();

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Notification deleted.');
    }

    /**
     * Clear all notifications
     */
    public function clearAll(Request $request)
    {
        Notification::where('user_id', auth()->id())->delete();

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'All notifications cleared.');
    }

    /**
     * Get unread notifications count (AJAX)
     */
    public function unreadCount()
    {
        $count = Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }
}
