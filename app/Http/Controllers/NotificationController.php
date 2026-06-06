<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function read()
    {
        Notification::where('user_id', auth()->id())
            ->update([
                'seen' => true
            ]);

        return response()->json(['success' => true]);
    }

    public function messageRead()
    {
        Chat::where('receiver_id', auth()->id())
            ->update([
                'status' => 'seen'
            ]);

        return response()->json(['success' => true]);
    }
}
