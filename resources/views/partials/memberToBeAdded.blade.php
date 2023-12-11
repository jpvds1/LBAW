<article class="to_be_added">
    <p class="t_b_m">
        {{$user->getName()}}
    <article class="add_m_button">
        <form action="{{ route('addmember', ['idproject' => $project->getId(), 'iduser' => $user->getId()]) }}"
            method="POST">
            {{ csrf_field() }}
            <button type="submit" class="a_button">Add</button>
        </form>
    </article>
    </p>
</article>