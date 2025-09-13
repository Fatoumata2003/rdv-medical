<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\Utilisateur;

class NotificationsController extends Controller
{
    public function envoyer(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:utilisateurs,id',
            'type' => 'required|string',
            'message' => 'required|string',
        ]);

        $notification = Notification::create([
            'user_id' => $validated['user_id'],
            'type' => $validated['type'],
            'message' => $validated['message'],
            'lu' => false,
        ]);

        return response()->json([
            'message' => 'Notification envoyée',
            'notification' => $notification,
        ]);
    }

    public function liste(Request $request)
    {
        $notifications = $request->user()
            ->notifications()
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'notifications' => $notifications,
        ]);
    }


}
