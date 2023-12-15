<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;´
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function sendUserNotification(Request $request)
    {
        $this->authorize('sendUserNotification', Notification::class);
        $notification = new Notification();
        $notification->date = date('Y-m-d H:i:s');
        $notification->notification_type = $request->notification_type;
        $notification->idsender = Auth::user()->getId();
        $notification->idreceiver = $request->idreceiver;
        $notification->save();
    }
}
