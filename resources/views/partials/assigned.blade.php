<div class="m_assigned">
    @if ($task->idauthor == Auth::user()->iduser || $task->isUserAssigned(Auth::user()->iduser))
        <p>
            <a href = "/user/{{ $assignment->iduser }}">
                {{$assignment->get_user()}}
            </a>
            <article class="unassign">
            <form method="POST" action="{{route('unassignmember', ['idproject' => request('idproject'), 'idtask' => request('idtask'), 'iduser' => $assignment->iduser])}}">
                {{ csrf_field() }}
                @method('DELETE')
                <button class="unassign" type="submit">Unassign</button>
            </form>
            </article>
        </p>
    @else
        <p>
            <a href = "/user/{{ $assignment->iduser }}">
                {{$assignment->get_user()}}
            </a>
        </p>
    @endif
</div>