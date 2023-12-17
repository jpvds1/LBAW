<div class="container-fluid border">
    <div class="row">
        <div class="col">
            Task {{$notification->getNotificationType() == 'task completed' ? 'Completed' : 'Uncompleted'}}
        </div>
        <div class="col">
            {{$notification->getDate()}}
        </div>
    </div>
    <div class="row">
        <div class="col">
            <a href="{{ route('projecttask', ['idproject' => $notification->getIdProject(), 'idtask' => $notification->getIdOther()]) }}" class="col text-dark">
                {{$notification->getSender()->getName()}} {{$notification->getNotificationType() == 'task completed' ? 'completed' : 'uncompleted'}} task {{$notification->getTask()->getName()}} in {{$notification->getProject()->getName()}}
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