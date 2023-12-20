<article class="d-flex flex-row p-2 border border-2 border-primary pb-0 m-3">
        <div class="d-flex flex-column">
        <a class="mb-0 bigger_letter" href="/user/{{$user->getId()}}">{{$user->getUsername()}}</a>
        <p class="mb-0 ms-3">{{$user->getName()}}</p>
        <p class="mb-0 ms-3">{{$user->getEmail()}}</p>
        </div>
    <article class="add_m_button">
        <form action="{{ route('invitemember', ['idproject' => $project->getId(), 'iduser' => $user->getId()]) }}"
            method="POST">
            {{ csrf_field() }}
            <button type="submit" class="btn btn-primary">Invite</button>
        </form>
    </article>
</article>
