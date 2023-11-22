<div class="m_assigned">
    @if ($task->idauthor == Auth::user()->iduser || $task->isUserAssigned(Auth::user()->iduser))
        <p>
            {{$assignment->get_user()}}
            <form method="POST" action="{{route('unassignmember', ['idproject' => request('idproject'), 'idtask' => request('idtask'), 'iduser' => $assignment->iduser])}}">
                {{ csrf_field() }}
                @method('DELETE')
                <button type="submit">Unassign</button>
            </form>
        </p>
    @else
        <p>{{$assignment->get_user()}}</p>
    @endif
</div>