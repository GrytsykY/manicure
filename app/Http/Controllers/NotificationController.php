<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function read($notification)
    {
        $notification = auth()->user()
            ->notifications()
            ->whereKey($notification)
            ->firstOrFail();

        $bookingId = $notification->data['booking_id'] ?? null;

        $notification->markAsRead();

        if ($bookingId && Booking::whereKey($bookingId)->exists()) {
            return redirect()->route('admin.bookings.edit', $bookingId);
        }

        return redirect()->route('admin.bookings.index');
    }

    public function unread()
    {
        $notifications = auth()->user()
            ->unreadNotifications()
            ->latest()
            ->take(8)
            ->get();

        return response()->json([
            'count' => auth()->user()
                ->unreadNotifications()
                ->count(),

            'notifications' => $notifications->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'title' => $notification->data['title'] ?? 'Нове сповіщення',
                    'client_name' => $notification->data['client_name'] ?? 'Клієнт',
                    'service' => $notification->data['service'] ?? '',
                    'master' => $notification->data['master'] ?? '',
                    'appointment_date' => $notification->data['appointment_date'] ?? '',
                    'appointment_start' => $notification->data['appointment_start'] ?? '',
                ];
            }),
        ]);
    }
}
