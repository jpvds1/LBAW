@if ($projects->count() > 0)
        @foreach ($projects as $project)
            <article class="project">
            @include('partials.project', ['project' => $project])
            </article>
        @endforeach
    @else
        <p>No projects found.</p>
@endif