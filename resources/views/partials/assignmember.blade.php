<form method="POST" action="{{route('assignmember', ['idproject' => request('idproject'), 'idtask' => request('idtask')])}}">
    {{ csrf_field() }}

    <label for="assignedmember">Assign Member</label>
    <select class="select_user" name="iduser">
        
        @foreach($project->users as $user)
            @if(!$task->isUserAssigned($user->getId()))
                <option value="{{ $user->getId() }}">{{ $user->getUsername() }}</option>
            @endif
        @endforeach
    </select>
    <input type="hidden" name="idtask" value="{{$task->idtask}}">
    
    <button type="submit">
      Assign
    </button>
</form>