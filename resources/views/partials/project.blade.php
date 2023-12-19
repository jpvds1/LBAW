<div class="p-4 border border-4 border-tertiary">
    <div class="d-flex flex-column">
        <article class="d-flex flex-row">
            <h3><a href="/project/{{ $project->idproject }}">{{ $project->name }}</a></h3>
            @if(Auth::user()->getAdmin() == FALSE)
            <div class="ms-auto">
            @if($project->isFavorite())
            <form action="{{route('unfavorite')}}" method="POST">
                @csrf
                <input type="hidden" name="idproject" value="{{ $project->getId() }}">
                <button type="submit" class="button btn-primary ">Unfavorite</button>
            </form>
            @else
            <form action="{{route('favorite')}}" method="POST">
                @csrf
                <input type="hidden" name="idproject" value="{{ $project->getId() }}">
                <button type="submit" class="button btn-primary ">Favorite</button>
            </form>
            @endif
            </div>
        @endif
        </article>
        <article class="d-flex flex-row">
        <p>{{ $project->category }}</p>
            @if ($project->archived == TRUE)
            <p class="ms-auto text-decoration-underline">Archived</p>
            @endif
        </article>
        <p>{{ $project->description }}</p>
    </div>

</div>