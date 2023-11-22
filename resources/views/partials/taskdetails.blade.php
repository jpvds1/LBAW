<div class="taskdetails">
    <h2>{{$project->name}}</h2>
    
    <article class="top_task">
    <h3>{{$task->name}}</h3>
    @if ($task->idauthor == Auth::user()->iduser || $task->isUserAssigned(Auth::user()->iduser))
        <a href = "/project/{{ $project->idproject }}/task/{{$task->idtask}}/edit"><button class="edit_t_b" type="submit">Edit</button></a>
    @endif
    </article>


    <p class="desc">{{$task->description}}</p>
    
    <article class="t_details">
    <p>Date: {{$task->date}}</p>
    <p>Author: {{$author->name}}</p>
    <p>Priority: {{$task->priority}}</p>
    <p>Status: {{$task->status}} </p>
    </article>

    <h4>Assigned to:</h4>
</div>