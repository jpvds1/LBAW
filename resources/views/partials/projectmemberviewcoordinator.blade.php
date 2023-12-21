<div class="border-start border-2 border-primary ps-4 ms-5">
    @if ($project->isCoordinator($member->getId()))
    <p>
        <a href="/user/{{ $member->getId() }}">
            {{$member->getName()}}
        </a>
        (Coordinator)
    <form action="{{route('demotemember', ['idproject' => request('id'), 'iduser' => $member->getId()])}}"
        method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">Demote</button>
    </form>
    </p>
    @else
    <p>
        <a href="/user/{{ $member->getId() }}">
            {{$member->getName()}}
        </a>
    <article class="d-flex flex-row">
        <form action="{{route('promotemember', ['idproject' => request('id'), 'iduser' => $member->getId()])}}"
            method="POST">
            @csrf
            <button type="submit" class="btn btn-secondary me-3">Promote</button>
        </form>
        <form action="{{route('removemember', ['idproject' => request('id'), 'iduser' => $member->getId()])}}"
            method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Remove</button>
        </form>
    </article>
    </p>
    @endif
</div>