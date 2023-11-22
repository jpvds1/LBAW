@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <div class="project-container">
        @include('partials.sidebar', ['id' => $project->idproject])
        <section id="project">
            <h2>{{$project->name}}</h2>
            <p>Category: {{$project->category}}</p>
            <line></line>
            <p>{{$project->description}}</p>
        </section>
    </div>
@endsection