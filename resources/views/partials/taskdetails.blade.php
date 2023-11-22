<div class="taskdetails">
    <a href = "/project/{{$project->idproject}}"><h2>{{$project->name}}</h2></a>
    <h3>{{$task->name}}</h3>
    @if ($task->idauthor == Auth::user()->iduser || $task->isUserAssigned(Auth::user()->iduser))
        <a href = "/project/{{ $project->idproject }}/task/{{$task->idtask}}/edit"><button type="submit">Edit</button></a>
    @endif
    <p>{{$task->description}}</p>
    <p>Date: {{$task->date}}</p>
    <p>Author: {{$author->name}}</p>
    <p>Priority: {{$task->priority}}</p>
    <p>Status: {{$task->status}} </p>
    <h4>Assigned to:</h4>
</div>