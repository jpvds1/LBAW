@extends('layouts.app')

@section('content')

<section id="projects" class="grid">
    <div class="d-flex flex-row justify-content-between">
        <h2 class=>All Projects:</h2>
        <a class="button btn-primary button_letter mr-0" href="/createproject">Create Project</a>
    </div>
    <div class="col">
        @include('partials.projectsearch', ['projects' => $projects])
    </div>
</section>
@endsection