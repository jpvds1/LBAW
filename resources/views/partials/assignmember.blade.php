<form method="POST"
    action="{{route('assignmember', ['idproject' => request('idproject'), 'idtask' => request('idtask')])}}" class="d-flex flex-column my-auto">
    {{ csrf_field() }}
    <label for="assignedmember" >Assign Member</label>
    <div class="d-flex flex-row">
    <select class="w-50" name="iduser">

        @foreach($project->users as $user)
        @if(!$task->isUserAssigned($user->getId()))
        <option value="{{ $user->getId() }}">{{ $user->getUsername() }}</option>
        @endif
        @endforeach
    </select>
    <input type="hidden" name="idtask" value="{{$task->idtask}}">

    <button type="submit" class=" m-3 mt-0 button btn-primary button_letter">
        Assign
    </button>
    </div>
</form>