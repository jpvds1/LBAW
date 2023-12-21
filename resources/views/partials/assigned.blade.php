<div class="d-flex flex-row mt-0">
    @if (($task->idauthor == Auth::user()->iduser || $task->isUserAssigned(Auth::user()->iduser)) && $project->archived == FALSE)
    <p class="p-4 pt-0 pb-0">
        <a href="/user/{{ $assignment->iduser }}"  >
            {{$assignment->get_user()}}
        </a>
    <article class="unassign">
        <form method="POST"
            action="{{route('unassignmember', ['idproject' => request('idproject'), 'idtask' => request('idtask'), 'iduser' => $assignment->iduser])}}">
            {{ csrf_field() }}
            @method('DELETE')
            <button class="btn btn-primary button_letter" type="submit">Unassign</button>
        </form>
    </article>
    </p>
    @else
    <p>
        <a href="/user/{{ $assignment->iduser }}">
            {{$assignment->get_user()}}
        </a>
    </p>
    @endif
</div>