<div class="container">
    <div class="row">
        <div class="col">
            {{$notification->getNotificationType()}}
        </div>
        <div class="col">
            {{$notification->getDate()}}
        </div>
    </div>
    <div class="row">
        @if($notification->getIdProject() != null)
            {{$notification->getProject()->getName()}}
        @else 
            {{$notification->getSender()->getName()}}
        @endif
    </div>
</div>