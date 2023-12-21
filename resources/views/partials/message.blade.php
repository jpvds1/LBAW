@if(Auth::user()->getId() == $message->getSenderId())
<div class="border border-2 border-primary p-3 pb-0 m-5 w-75 rounded-5 ms-auto">
    <div class="d-flex flex-row">
    <p>{{$message->getSender()->getUsername()}}</p>
    
    <p class="ms-auto">{{$message->getDate()}}</p>
    </div>
    <div class="d-flex flex-row">
    <p>{{$message->getContent()}}</p>
        <div id="deletemessageform" class="ms-auto">
            <form method="post" action="{{route('deletemessage', ['id' => request('id')])}}">
                @csrf
                @method('delete')
                <input type="hidden" name="receiverid" value="{{request('id')}}">
                <input type="hidden" name="messageid" value="{{ $message->getId() }}">
                <button type="submit" class="btn btn-danger button_letter">Delete</button>
            </form>
        </div>
    </div>
</div>
@else
<div class="border border-2 p-3 pb-0 m-5 w-75 rounded-5">
    <div class="d-flex flex-row">
    <p>{{$message->getSender()->getUsername()}}</p>
    
    <p class="ms-auto">{{$message->getDate()}}</p>
    </div>
    <div class="d-flex flex-row">
    <p>{{$message->getContent()}}</p>
    </div>
</div>

@endif