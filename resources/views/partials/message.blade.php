<div class="message" class="border border-2 border-primary bg-primary">
    <p>{{$message->getSender()->getUsername()}}</p>
    <p>{{$message->getContent()}}</p>
    <p>{{$message->getDate()}}</p>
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