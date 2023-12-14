<div class="message">
    <p>{{$message->getSender()->getUsername()}}</p>
    <p>{{$message->getContent()}}</p>
    <p>{{$message->getDate()}}</p>
    @if($message->getRead())
        <p>Read</p>
    @else
        <p>Unread</p>
    @endif
    @if(Auth::user()->getId() == $message->getSenderId())
        <div id="deletemessageform">
            <form method="post" action="{{route('deletemessage', ['id' => request('id')])}}">
                @csrf
                @method('delete')
                <input type="hidden" name="receiverid" value="{{request('id')}}">
                <input type="hidden" name="messageid" value="{{ $message->getId() }}">
                <button type="submit">X</button>
            </form>
        </div>
    @endif
</div>