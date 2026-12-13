<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function markAsRead(Request $request, string $notification): RedirectResponse
    {
        $userNotification = $request->user()
            ->notifications()
            ->whereKey($notification)
            ->firstOrFail();

        $userNotification->markAsRead();

        return redirect()
            ->route('admin.transactions.index')
            ->with('status', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllAsRead(Request $request): RedirectResponse
    {
        $request->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return redirect()
            ->route('admin.transactions.index')
            ->with('status', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function destroy(Request $request, string $notification): RedirectResponse
    {
        $request->user()
            ->notifications()
            ->whereKey($notification)
            ->firstOrFail()
            ->delete();

        return redirect()
            ->route('admin.transactions.index')
            ->with('status', 'Notifikasi berhasil dihapus.');
    }

    public function destroyAll(Request $request): RedirectResponse
    {
        $request->user()
            ->notifications()
            ->delete();

        return redirect()
            ->route('admin.transactions.index')
            ->with('status', 'Semua notifikasi berhasil dihapus.');
    }
}
