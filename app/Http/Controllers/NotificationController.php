<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    private function currentActor()
    {
        return Auth::guard('organizer')->user() ?? Auth::guard('web')->user();
    }

    public function index(Request $request)
    {
        $actor = $this->currentActor();
        abort_unless($actor, 401);

        $filter = $request->query('filter', 'all');
        $query = $actor->notifications()->latest();

        if ($filter === 'unread') {
            $query->whereNull('read_at');
        }

        $notifications = $query->paginate(15)->withQueryString();
        $unreadCount = $actor->unreadNotifications()->count();

        return view('notification.notifications', compact('notifications', 'unreadCount', 'filter'));
    }

    public function markAsRead(Request $request, string $id)
    {
        $actor = $this->currentActor();
        abort_unless($actor, 401);

        $notification = $actor->notifications()->findOrFail($id);
        $notification->markAsRead();

        if ($request->boolean('redirect') && !empty($notification->data['url'])) {
            return redirect($notification->data['url']);
        }

        return redirect()->back()->with('success', 'Notification marked as read.');
    }

    public function markAllAsRead()
    {
        $actor = $this->currentActor();
        abort_unless($actor, 401);

        $actor->unreadNotifications->markAsRead();

        return redirect()->back()->with('success', 'All notifications marked as read.');
    }

    public function destroy(string $id)
    {
        $actor = $this->currentActor();
        abort_unless($actor, 401);

        $notification = $actor->notifications()->findOrFail($id);
        $notification->delete();

        return redirect()->back()->with('success', 'Notification deleted.');
    }
}
