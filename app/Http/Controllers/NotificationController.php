<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

use App\Models\CrmNotification;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
{
        /** @var User $user */
        $user = Auth::user();
        $notifications = $user->notifications()->orderBy('created_at', 'desc')->paginate(20);
        $unreadCount = $user->notifications()->whereNull('read_at')->count();
        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    public function getUnread(): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();   
        $unread = $user->notifications()
            ->whereNull('read_at')
            ->count();

        $notifications = $user->notifications()
            ->whereNull('read_at')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        return response()->json([
            'unread_count' => $unread,
            'notifications' => $notifications,
        ]);
    }

    public function mark(CrmNotification $notification): RedirectResponse
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->update(['read_at' => now()]);

        return redirect()->back();
    }

    public function markAll(): RedirectResponse
{
        /** @var User $user */
        $user = Auth::user();
        $user->notifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return redirect()->back();
    }

    public function destroy(CrmNotification $notification): RedirectResponse
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->delete();

        return redirect()->back()->with('success', 'Notification deleted.');
    }
}
