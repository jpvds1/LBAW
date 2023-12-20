<div class="taskdetails">
<h3><a href="/project/{{ $project->idproject }}">{{ $project->name }}</a></h3>

    <article class="d-flex flex-row ">
        <h3>{{$task->name}}</h3>
        <div class="ms-auto">
        @if (($task->idauthor == Auth::user()->getId() || $task->isUserAssigned(Auth::user()->getId())) && $project->archived == FALSE)
        <a href="/project/{{ $project->idproject }}/task/{{$task->idtask}}/edit">
            <button class="button btn-primary button_letter" type="submit" >Edit Task</button></a>
        @endif
        </div>
    </article>


    <p class="desc">{{$task->description}}</p>

    <article class="add_space font-size-2 border-start border-primary border-3 p-4 pt-0 pb-0">
        <p class="p-0 m-0">Date: {{$task->date}}</p>
        <p class="p-0 m-0">Author:
            <a href="/user/{{ $task->idauthor }}">
                {{$task->getAuthorName()}}
            </a>
        </p>
        <p class="p-0 m-0">Priority: {{$task->priority}}</p>
        <p class="p-0 m-0">Status: {{$task->status}} </p>
    </article>

    <h4 class="mt-3">Assigned to:</h4>
</div>