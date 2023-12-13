<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

use App\Models\DirectMessage;

class DirectMessageController extends Controller
{
    public function showDMs()
    {
        $this->authorize('showDMs', DirectMessage::class);
        $user = Auth::user();
        //ir buscar a lista de users únicos que me mandaram ou receberam uma mensagem minha
        return view('pages.directmessages', ['users' => $users]);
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

        $newMessage = DirectMessage::find($message->getId());

        return response()->json(['message' => $newMessage]);
    }

    public function deleteMessage(Request $request)
    {
        $message = DirectMessage::findOrFail($request->messageid);
        $this->authorize('deleteMessage', $message);

        $message->delete();

        return redirect('/messages/'.strval($request->receiverid));
    }
}
