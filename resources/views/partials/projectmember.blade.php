<div class="projectmember">
    @if ($project->isCoordinator($member->iduser))
        <p>{{$member->name}} (Coordinator)</p>
    @else
        <p>{{$member->name}}</p>
    @endif
</div>