@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <section id="project">
        <h2>{{$project->name}}</h2>
        <p>{{$project->description}}</p>
        <a href = "/project/{{$project->idproject}}/tasks"><button type="submit">Tasks</button></a>
        <a href = "/project/{{$project->idproject}}/members"><button type="submit">Members</button></a>
    </section>
@endsection