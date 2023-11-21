@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <section id="project">
        <a href = "/project/{{$project->idproject}}"><h2>{{$project->name}}</h2></a>
        <h3>{{$task->name}}</h3>
        <p>{{$task->description}}</p>
    </section>
@endsection