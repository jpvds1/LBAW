<div class="container-fluid border border-5 border-primary m-3">
    <div class="row">
        <div class="col-8">
            <a href="/project/{{ $project->idproject }}/task/{{$task->idtask}}" class="text-dark">
                <div class="d-flex flex-column">    
                    <h3>{{$task->name}}</h3>
                    <p class="flex-grow-1">{{$task->status}}</p>
                </div>
                <p>{{$task->description}}</p>
            </a>
        </div>
        <div class="col-4 d-flex flex-row align-items-center justify-content-end">
            @if($task->isUserAssigned(Auth::user()->getId()) || $task->getProject()->isCoordinator(Auth::user()->getId()))
                @if($task->status == 'finished')
                    <form action="{{route('uncompletetask')}}" method="POST">
                        @csrf
                        <input type="hidden" name="idtask" value="{{$task->getId()}}">
                        <button class="btn btn-primary square check" type="submit"></button>
                    </form>
                @else
                    <form action="{{route('completetask')}}" method="POST">
                        @csrf
                        <input type="hidden" name="idtask" value="{{$task->getId()}}">
                        <button class="btn btn-primary square" type="submit"></button>
                    </form>
                @endif
            @endif
        </div>
    </div>
</div>
