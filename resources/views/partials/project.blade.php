<div class="project_info">
    @if(Auth::user()->getAdmin() == FALSE)
        @if($project->isFavorite())
        <form action="{{route('unfavorite')}}" method="POST">
            @csrf
            <input type="hidden" name="idproject" value="{{ $project->getId() }}">
            <button type="submit" class="btn btn-primary">Unfavorite</button>
        </form>
        @else
        <form action="{{route('favorite')}}" method="POST">
            @csrf
            <input type="hidden" name="idproject" value="{{ $project->getId() }}">
            <button type="submit" class="btn btn-primary">Favorite</button>
        </form>
        @endif
    @endif
    <article class="top_proj">
        <h3 class="title"><a href="/project/{{ $project->idproject }}">{{ $project->name }}</a></h3>
        <p>{{ $project->category }}</p>
        @if ($project->archived == TRUE)
        <p>Archived</p>
        @endif
    </article>
    <p>{{ $project->description }}</p>

</div>