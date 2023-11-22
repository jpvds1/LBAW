<div class="projectmember">
    @if ($project->isCoordinator($member->getId()))
        <p>{{$member->getName()}} (Coordinator)</p>
    @else
        <p>{{$member->getName()}}</p>
    @endif
</div>