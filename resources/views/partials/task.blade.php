<div class="container-fluid d-flex justify-content-start border border-5 border-primary">
    <div class="d-flex justify-content-start row">
        <div class="col flex-grow-1">
            <a href="/project/{{ $project->idproject }}/task/{{$task->idtask}}" class="text-dark">
                <h3>{{$task->name}}</h3>
                <p>{{$task->status}}</p>
                <p>{{$task->description}}</p>
            </a>
        </div>
        <div class="col-auto d-flex align-items-center">
            @if($task->isUserAssigned(Auth::user()->getId()) || $task->getProject()->isCoordinator(Auth::user()->getId()))
                @if($task->status == 'finished')
                    <form action="{{route('uncompletetask')}}" method="POST">
                        @csrf
                        <input type="hidden" name="idtask" value="{{$task->getId()}}">
                        <button class="btn square check"></button>
                    </form>
                @else
                    <form action="{{route('completetask')}}" method="POST">
                        @csrf
                        <input type="hidden" name="idtask" value="{{$task->getId()}}">
                        <button class="btn square"></button>
                    </form>
                @endif
            @endif
        </div>
    </div>
</div>
