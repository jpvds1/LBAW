<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        return redirect('/user/messages/'.strval($request->receiverid));
    }
}
