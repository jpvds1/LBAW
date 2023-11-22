<div class="m_assigned">
    @if ($task->idauthor == Auth::user()->iduser || $task->isUserAssigned(Auth::user()->iduser))
        <p>
            {{$assignment->get_user()}}
            <article class="unassign">
            <form method="POST" action="{{route('unassignmember', ['idproject' => request('idproject'), 'idtask' => request('idtask'), 'iduser' => $assignment->iduser])}}">
                {{ csrf_field() }}
                @method('DELETE')
                <button class="unassign" type="submit">Unassign</button>
            </form>
            </article>
        </p>
    @else
        <p>{{$assignment->get_user()}}</p>
    @endif
</div>