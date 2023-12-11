<div class="container-fluid">
    <div class="row">
        @if ($task->getStatus() == 'finished')
            <div class="col d-flex flex-column text-decoration-line-through text-secondary">
                {{$task->getName()}}
            </div>
            <div class="col">
                <form action="{{route('uncompletetask')}}" method="POST">
                    @csrf
                    <input type="hidden" name="idtask" value="{{$task->getId()}}">
                    <button class="btn square check"></button>
                </form>
            </div>
        @else
            <div class="col d-flex flex-column">
                {{$task->getName()}}
            </div>
            <div class="col">
                <form action="{{route('completetask')}}" method="POST">
                    @csrf
                    <input type="hidden" name="idtask" value="{{$task->getId()}}">
                    <button class="btn square"></button>
                </form>
            </div>
        @endif
    </div>
</div>