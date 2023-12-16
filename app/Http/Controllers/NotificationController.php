<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use App\Models\Project;

class NotificationController extends Controller
{
    public function showUserNotifications()
    {
        $this->authorize('showUserNotifications', Notification::class);

        $notifications = Notification::where('idreceiver', Auth::user()->getId())->orderBy('date', 'desc')->get();
        return view('pages.notifications', ['notifications' => $notifications]);
    }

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

    public function sendProjectNotification(Request $request)
    {
        $this->authorize('sendProjectNotification', Notification::class);

        $project = Project::find($request->project_id);

        foreach($project->users as $user)
        {
            if($user->getId() != Auth::user()->getId())
            {
                $notification = new Notification();
                $notification->date = date('Y-m-d H:i:s');
                $notification->notification_type = $request->notification_type;
                $notification->idsender = Auth::user()->getId();
                $notification->idreceiver = $user->getId();
                $notification->idproject = $request->project_id;
                $notification->save();
            }
        }
    }

    public function sendUserProjectNotification(Request $request)
    {
        $this->authorize('sendUserProjectNotification', Notification::class);

        $notification = new Notification();
        $notification->date = date('Y-m-d H:i:s');
        $notification->notification_type = $request->notification_type;
        $notification->idsender = Auth::user()->getId();
        $notification->idreceiver = $request->idreceiver;
        $notification->idproject = $request->project_id;
        $notification->save();
    }

    public function deleteNotification(Request $request)
    {
        $this->authorize('deleteNotification', Notification::class);

        $notification = Notification::find($request->idnotification);
        $notification->delete();

        return redirect()->route('notifications', ['iduser' => Auth::user()->getId()])->with('success', 'Notification deleted successfully');
    }
}
