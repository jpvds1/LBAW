<div class="container-fluid border border-primary p-2">
    <div class="row">
        <div class="col-9 p-4 pt-0 pb-0 bigger_letter ">
            Task {{$notification->getNotificationType() == 'task assigned' ? 'Assignement' : 'Unassignement'}}
        </div>
        <div class="col-3 text-center border-start border-2">
            {{$notification->getDate()}}
        </div>
    </div>
    <div class="row">
    <div class="col-9 p-4 pb-0">
            <a href="{{ route('projecttask', ['idproject' => $notification->getIdProject(), 'idtask' => $notification->getIdOther()]) }}">
                {{$notification->getSender()->getName()}} {{$notification->getNotificationType() == 'task assigned' ? 'assigned you to' : 'unassigned you from'}} {{$notification->getTask()->getName()}} in {{$notification->getProject()->getName()}}
            </a>
        </div>
        <div class="col">
        <div class="col-3 d-flex flex-column align-items-center border-start border-2 p-5 pt-0 pb-0">
        <form action="{{route('deletenotification', ['idnotification' => $notification->getId()])}}" method="POST">
                @csrf
                @method('DELETE')
                <input type="hidden" name="idnotification" value="{{$notification->getId()}}">
                <button type="submit" class="btn">Delete</button>
            </form>
        </div>
    </div>
</div>