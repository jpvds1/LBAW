<aside class="sidebar bg-gray p-4 pt-5 h-100">
    <nav>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link text-black" href="/project/{{$id}}">Details</a></li>
            <li class="nav-item"><a class="nav-link text-black" href="/project/{{$id}}/members">Team</a></li>
            <li class="nav-item"><a class="nav-link text-black" href="/project/{{$id}}/tasks">Tasks</a></li>
            <li class="nav-item"><a class="nav-link text-black" href="/project/{{$id}}/forum">Forum</a></li>
            @if (Auth::user()->isCoordinator($id) || Auth::user()->getAdmin())
                <li class="nav-item"><a class="nav-link text-black" href="/project/{{$id}}/logbook">Logbook</a></li>
            @endif
        </ul>
    </nav>
</aside>