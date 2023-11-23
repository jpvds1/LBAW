<div class="projectmember">
    @if ($project->isCoordinator($member->getId()))
        <p>
            <a href = "/user/{{ $member->getId() }}">
                {{$member->getName()}}
            </a>
            (Coordinator)
        </p>
    @else
        <p>
            <a href = "/user/{{ $member->getId() }}">
                {{$member->getName()}}
            </a>
        </p>
    @endif
</div>