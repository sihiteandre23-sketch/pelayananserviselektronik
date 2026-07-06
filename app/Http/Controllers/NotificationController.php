<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Halaman daftar semua notifikasi untuk pelanggan.
     */
    public function index()
    {
        $notifications = Auth::user()->notifications()->latest()->get();
        return view('pelanggan.notifications.index', compact('notifications'));
    }

    /**
     * Tandai satu notifikasi sebagai dibaca dan redirect ke URL-nya.
     */
    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()->where('id', $id)->first();

        if ($notification) {
            $notification->markAsRead();
            return redirect($notification->data['url']);
        }

        return back();
    }

    /**
     * Tandai semua notifikasi sebagai dibaca.
     */
    public function markAllRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        return back()->with('success', 'Semua notifikasi berhasil ditandai sebagai dibaca.');
    }
}
