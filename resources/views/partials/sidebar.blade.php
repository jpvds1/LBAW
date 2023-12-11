<aside class="sidebar">
    <nav>
        <ul>
            <li><a href="/project/{{$id}}">Details</a></li>
            <li><a href="/project/{{$id}}/members">Team</a></li>
            <li><a href="/project/{{$id}}/tasks">Tasks</a></li>
            <li><a href="/project/{{$id}}/forum">Forum</a></li>
            <li><a href="/project/{{$id}}/checklist">Checklist</a></li>
            @if (Auth::user()->isCoordinator($id))
                <li><a href="/project/{{$id}}/logbook">Logbook</a></li>
            @endif
        </ul>
    </nav>
</aside>