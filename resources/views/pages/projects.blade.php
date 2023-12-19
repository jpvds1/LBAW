@extends('layouts.app')

@section('content')

<section id="projects">
    <div class="top">
        <h2>All Projects:</h2>
        <a class="create_button" href="/createproject">Create Project</a>
    </div>
    <div class="col">
        @include('partials.projectsearch', ['projects' => $projects])
    </div>
</section>
@endsection