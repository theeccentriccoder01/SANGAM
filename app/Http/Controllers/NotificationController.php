<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Return recent notifications for the authenticated user (JSON).
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $limit = (int) $request->query('limit', 10);
        $limit = $limit > 0 && $limit <= 50 ? $limit : 10;

        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get(['id','type','title','message','action_url','read_at','created_at']);

        return response()->json([
            'success' => true,
            'data' => $notifications,
            'unread_count' => Notification::where('user_id', $user->id)->whereNull('read_at')->count(),
        ]);
    }

    /**
     * Mark a notification as read.
     */
    public function markRead(Notification $notification)
    {
        $this->authorizeAccess($notification);
        $notification->markAsRead();
        return response()->json(['success' => true]);
    }

    /**
     * Full list view with pagination.
     */
    public function list(Request $request)
    {
        $user = Auth::user();
        $perPage = (int) $request->query('per_page', 15);
        $perPage = $perPage > 0 && $perPage <= 50 ? $perPage : 15;
        $tab = $request->query('tab', 'all');
        $base = Notification::where('user_id', $user->id)->orderBy('created_at', 'desc');
        $query = clone $base;
        if ($tab === 'unread') {
            $query->whereNull('read_at');
        }
        $notifications = $query->paginate($perPage)->appends(['tab' => $tab]);
        $unreadCount = (clone $base)->whereNull('read_at')->count();
        $totalCount = (clone $base)->count();
        return view('notifications.index', [
            'notifications' => $notifications,
            'tab' => $tab,
            'unreadCount' => $unreadCount,
            'totalCount' => $totalCount,
        ]);
    }

    /**
     * Mark all unread notifications as read for the current user.
     */
    public function readAll(Request $request)
    {
        $user = Auth::user();
        $affected = Notification::where('user_id', $user->id)->whereNull('read_at')->update(['read_at' => now()]);
        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'updated' => $affected]);
        }
        return back()->with('success', 'All notifications marked as read.');
    }

    protected function authorizeAccess(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
