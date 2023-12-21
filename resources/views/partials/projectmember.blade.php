<div class="border-start border-2 border-primary ps-4 ms-5">
    @if ($project->isCoordinator($member->getId()))
    <p>
        <a href="/user/{{ $member->getId() }}">
            {{$member->getName()}}
        </a>
        (Coordinator)
    </p>
    @else
    <p>
        <a href="/user/{{ $member->getId() }}">
            {{$member->getName()}}
        </a>
    </p>
    @endif
</div>