<aside class="sidebar">
    <nav>
        <ul>
            <li><a href="/project/{{$id}}">Details</a></li>
            <li><a href="/project/{{$id}}/members">Team</a></li>
            <li><a href="/project/{{$id}}/tasks">Tasks</a></li>
            @if (Auth::user()->isCoordinator($id))
                <li><a href="/project/{{$id}}/logbook">Logbook</a></li>
            @endif
            <!--<li><a href="/project/{{$id}}">Forum</a></li>-->
        </ul>
    </nav>
</aside>