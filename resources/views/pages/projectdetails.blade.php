@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <section id="project">
        <h2>{{$project->name}}</h2>
        <p>{{$project->description}}</p>
        <a href = "/tasks/{{$project->idproject}}"><button type="submit">Tasks</button></a>
    </section>
@endsection