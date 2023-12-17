<div class="container-fluid border">
    <div class="row">
        <div class="col">
            New messages
        </div>
        <div class="col">
            {{$notification->getDate()}}
        </div>
    </div>
    <div class="row">
        <div class="col">
            <a href="/messages/{{$notification->getSender()->getId()}}" class="col text-dark">
                {{$notification->getSender()->getName()}} sent you new messages
            </a>
        </div>
        <div class="col">
            <form action="{{route('deletenotification', ['idnotification' => $notification->getId()])}}" method="POST">
                @csrf
                @method('DELETE')
                <input type="hidden" name="idnotification" value="{{$notification->getId()}}">
                <button type="submit" class="btn">Delete</button>
            </form>
        </div>
    </div>
</div>