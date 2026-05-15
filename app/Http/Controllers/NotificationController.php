<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    // Show all notifications
    public function index()
    {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    // Show single notification
    public function show(DatabaseNotification $notification)
    {
        // ✅ Security: ensure this notification belongs to the logged-in user
        abort_if($notification->notifiable_id !== auth()->id(), 403);

        // Mark as read
        if ($notification->unread()) {
            $notification->markAsRead();
        }

        return view('notifications.show', compact('notification'));
    }

    public function markAllRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'All notifications marked as read.');
    }

    // Single delete
    public function destroy($id)
    {
        $notification = DatabaseNotification::where('id', $id)->firstOrFail();

        // ✅ Security: only owner can delete
        abort_if($notification->notifiable_id !== auth()->id(), 403);

        $notification->delete();

        return back()->with('success', 'Message deleted.');
    }

    // Delete all
    public function destroyAll(Request $request)
{
    $request->user()->notifications()->delete();
    return back()->with('success', 'All notifications deleted.');
}
}