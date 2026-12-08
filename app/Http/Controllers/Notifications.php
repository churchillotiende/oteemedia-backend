<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;

class Notifications extends Controller
{
    public function clear(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Ensure PHPStan understands that $user is an instance of User
        if (! $user instanceof \App\Models\User) {
            return response()->json(['success' => false], 403);
        }

        /** @var \Illuminate\Support\Collection<int, \Illuminate\Notifications\DatabaseNotification> $unreadNotifications */
        $unreadNotifications = $user->getUnreadNotifications();

        // Mark each notification as read
        foreach ($unreadNotifications as $notification) {
            $notification->markAsRead();
        }

        return response()->json(['success' => true]);
    }
}
