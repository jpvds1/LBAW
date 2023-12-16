<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;   
use App\Models\User;
use Illuminate\Support\Facades\Log;

use App\Models\DirectMessage;

class DirectMessageController extends Controller
{
    public function showDMs()
    {
        $this->authorize('showDMs', DirectMessage::class);
        $user = Auth::user();

        $messageSenderIds = DirectMessage::where('receiver', $user->getId())->pluck('sender')->unique();
        Log::info($messageSenderIds);
        $messageReceiverIds = DirectMessage::where('sender', $user->getId())->pluck('receiver')->unique();
        Log::info($messageReceiverIds);

        $relatedUserIds = $messageSenderIds->merge($messageReceiverIds)->unique();

        $usersWithMessages = User::whereIn('iduser', $relatedUserIds)->get();

        return view('pages.directmessages', ['users' => $usersWithMessages]);
    }

    public function showMessages(string $iduser)
    {
        $authid = Auth::user()->getId();

        $this->authorize('showMessages', DirectMessage::class);

        $messages = DirectMessage::where(function ($query) use ($authid, $iduser) {
            $query->where('sender', $authid)->where('receiver', $iduser);
        })->orWhere(function ($query) use ($authid, $iduser) {
            $query->where('sender', $iduser)->where('receiver', $authid);
        })->limit(10)->orderBy('date', 'asc')->get();

        return view('pages.messages', ['messages' => $messages]);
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
