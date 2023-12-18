@extends('layouts.app')

@section('content')

<section id="projects" class="grid">
    <div class="d-flex flex-row justify-content-between">
        <h2 class=>All Projects:</h2>
        <a class="button btn-primary button_letter mr-0" href="/createproject">Create Project</a>
    </div>
    @if ($projects->count() > 0)
    @foreach ($projects as $project)
    <article class="project d-flex flex-column">
        @include('partials.project', ['project' => $project])

    </article>
    @endforeach
    @else
    <p>No projects found for this user.</p>
    @endif
</section>
@endsection