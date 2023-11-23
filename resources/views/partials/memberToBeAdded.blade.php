<p>
    {{$user->getUsername()}}
    {{$user->getName()}}
    <form action="{{ route('addmember', ['idproject' => $project->getId(), 'iduser' => $user->getId()]) }}" method="POST">
        {{ csrf_field() }}
        <button type="submit" class="btn btn-primary">Add</button>
    </form>
</p>