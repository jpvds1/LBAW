@extends('layouts.app')

@section('content')

<section id="projects" class="grid">
    
    <div class="col">
        @include('partials.projectsearch', ['projects' => $projects])
    </div>
</section>
@endsection