<div class="projectmember">
    @if ($project->isCoordinator($member->getId()))
        <p>
            <a href = "/user/{{ $member->getId() }}">
                {{$member->getName()}}
            </a> 
            (Coordinator)
            <form action="{{route('demotemember', ['idproject' => request('id'), 'iduser' => $member->getId()])}}" method="POST">
                @csrf
                <button type="submit">Demote</button>
            </form>
        </p>
    @else
        <p>
            <a href = "/user/{{ $member->getId() }}">
                {{$member->getName()}}
            </a>
            <article class="team_buttons">
            <form action="{{route('promotemember', ['idproject' => request('id'), 'iduser' => $member->getId()])}}" method="POST">
                @csrf
                <button type="submit">Promote</button>
            </form>
            <form action="{{route('removemember', ['idproject' => request('id'), 'iduser' => $member->getId()])}}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Remove</button>
            </form>
            </article>
        </p>
    @endif
</div>