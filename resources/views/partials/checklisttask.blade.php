<div class="container-fluid">
    <div class="row">
        @if ($task->getStatus() == 'finished')
            <div class="col d-flex flex-column text-decoration-line-through text-secondary">
                {{$task->getName()}}
            </div>
            <div class="col">
                <div class="square check"></div>
            </div>
        @else
            <div class="col d-flex flex-column">
                {{$task->getName()}}
            </div>
            <div class="col">
                <div class="square"></div>
            </div>
        @endif
    </div>
</div>