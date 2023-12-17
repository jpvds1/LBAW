<div class="container-fluid border">
    <div class="row">
        <div class="col">
            {{$notification->getNotificationType() == 'follow' ? 'New follower' : 'Lost follower'}}
        </div>
        <div class="col">
            {{$notification->getDate()}}
        </div>
    </div>
    <div class="row">
        <div class="col">
            <a href="{{route('followers', ['id' => Auth::user()->getId()])}}" class="col text-dark">
                {{$notification->getSender()->getName()}} {{$notification->getNotificationType() == 'follow' ? 'started following' : 'unfollowed'}} you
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