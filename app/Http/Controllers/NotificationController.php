<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use App\Models\Project;
use App\Models\Task;

class NotificationController extends Controller
{
    public function showUserNotifications()
    {
        $this->authorize('showUserNotifications', Notification::class);

        $notifications = Notification::where('idreceiver', Auth::user()->getId())->orderBy('date', 'desc')->get();
        return view('pages.notifications', ['notifications' => $notifications]);
    }

    public function sendUserNotification(int $idreceiver, string $notification_type, int $idother = null)
    {
        $this->authorize('sendUserNotification', Notification::class);

        $notification = new Notification();
        $notification->date = date('Y-m-d H:i:s');
        $notification->notification_type = $notification_type;
        $notification->idsender = Auth::user()->getId();
        $notification->idreceiver = $idreceiver;
        $notification->idother = $idother;
        $notification->save();
    }

    public function sendProjectNotification(int $idreceiver, string $notification_type, int $idproject, int $idother = null)
    {
        $this->authorize('sendProjectNotification', Notification::class);

        $project = Project::find($idproject);

        foreach($project->users as $user)
        {
            if($user->getId() != Auth::user()->getId())
            {
                $notification = new Notification();
                $notification->date = date('Y-m-d H:i:s');
                $notification->notification_type = $notification_type;
                $notification->idsender = Auth::user()->getId();
                $notification->idreceiver = $user->getId();
                $notification->idproject = $idproject;
                $notification->idother = $idother;
                $notification->save();
            }
        }
    }

    public function sendUserProjectNotification(int $idreceiver, string $notification_type, int $idproject, int $idother = null)
    {
        $this->authorize('sendUserProjectNotification', Notification::class);

        $notification = new Notification();
        $notification->date = date('Y-m-d H:i:s');
        $notification->notification_type = $notification_type;
        $notification->idsender = Auth::user()->getId();
        $notification->idreceiver = $idreceiver;
        $notification->idproject = $idproject;
        $notification->idother = $idother;
        $notification->save();
    }

    public function sendTaskNotification(string $notification_type, int $idproject, int $idtask)
    {
        $this->authorize('sendTaskNotification', Notification::class);

        $project = Project::findOrFail($idproject);
        $task = Task::findOrFail($idtask);

        foreach($project->users as $user)
        {
            if($user->getId() != Auth::user()->getId() && ($project->isCoordinator($user->getId()) || $task->isUserAssigned($user->getId())))
            {
                $notification = new Notification();
                $notification->date = date('Y-m-d H:i:s');
                $notification->notification_type = $notification_type;
                $notification->idsender = Auth::user()->getId();
                $notification->idreceiver = $user->getId();
                $notification->idproject = $idproject;
                $notification->idother = $idtask;
                $notification->save();
            }
        }
    }

    public function deleteNotification(Request $request)
    {
        $this->authorize('deleteNotification', Notification::class);

        $notification = Notification::find($request->idnotification);
        $notification->delete();

        return redirect()->route('notifications', ['iduser' => Auth::user()->getId()])->with('success', 'Notification deleted successfully');
    }
}
