<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;   
use App\Models\User;
use Illuminate\Support\Facades\Log;

use App\Models\DirectMessage;
use App\Models\Notification;
use App\Http\Controllers\NotificationController;

class DirectMessageController extends Controller
{
    private $notificationController;

    public function __construct()
    {
        $this->notificationController = new NotificationController();
    }
    public function showDMs()
    {
        $this->authorize('showDMs', DirectMessage::class);
        $user = Auth::user();

        $messageSenderIds = DirectMessage::where('receiver', $user->getId())->pluck('sender')->unique();
        $messageReceiverIds = DirectMessage::where('sender', $user->getId())->pluck('receiver')->unique();

        $relatedUserIds = $messageSenderIds->merge($messageReceiverIds)->unique();

        $usersWithMessages = User::whereIn('iduser', $relatedUserIds)->get();

        return view('pages.directmessages', ['users' => $usersWithMessages]);
    }

    public function showMessages(Request $request)
    {
        $iduser = $request->id;
        
        $user = Auth::user();

        $messageSenderIds = DirectMessage::where('receiver', $user->getId())->pluck('sender')->unique();
        $messageReceiverIds = DirectMessage::where('sender', $user->getId())->pluck('receiver')->unique();

        $relatedUserIds = $messageSenderIds->merge($messageReceiverIds)->unique();

        $users = User::whereIn('iduser', $relatedUserIds)->get();

        if($users)
        {
            log::info('users is true');
        }
        else
        {
            log::info('users is false');
        }
        if(ValidationController::validateUrl($iduser)){
            return view('pages.invalidurl');
        }

        $this->authorize('showMessages', DirectMessage::class);
        $authid = Auth::user()->getId();

        $messages = DirectMessage::where(function ($query) use ($authid, $iduser) {
            $query->where('sender', $authid)->where('receiver', $iduser);
        })->orWhere(function ($query) use ($authid, $iduser) {
            $query->where('sender', $iduser)->where('receiver', $authid);
        })->limit(10)->orderBy('date', 'desc')->get();

        return view('pages.messages', ['messages' => $messages, 'users' => $users]);
    }

    public function createMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:400'
        ]);

        $this->authorize('createMessage', DirectMessage::class);

        $message = new DirectMessage();
        $message->content = $request->message;
        $message->date = date('Y-m-d H:i:s');
        $message->sender = Auth::user()->getId();
        $message->receiver = $request->receiverid;
        $message->read = false;
        $message->save();

        $html = view('partials.message', ['message' => $message])->render();

        if(!Notification::where('idreceiver', $request->receiverid)->where('notification_type', 'direct message')->where('idsender', Auth::user()->getId())->exists())
        {
            $this->notificationController->sendUserNotification($request->receiverid, 'direct message');
        }

        return response()->json(['html' => $html]);
    }

    public function deleteMessage(Request $request)
    {
        $message = DirectMessage::findOrFail($request->messageid);
        $this->authorize('deleteMessage', $message);

        $message->delete();

        return redirect('/messages/'.strval($request->receiverid));
    }
}
