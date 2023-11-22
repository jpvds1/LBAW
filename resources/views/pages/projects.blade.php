@extends('layouts.app')

@section('content')

    <section id="projects">
        <div class= "top">
        <h2>All Projects:</h2>
        <a class="create_button" href="/createproject">Create Project</a>
        </div>
    @if ($projects->count() > 0)
        @foreach ($projects as $project)
        <article class="project">
            @include('partials.project', ['project' => $project])
            
        </article>
        @endforeach
    @else
        <p>No projects found for this user.</p>
    @endif
    </section>
@endsection
