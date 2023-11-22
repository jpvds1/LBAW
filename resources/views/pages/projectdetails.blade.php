@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <div class="project-container">
        <aside class="sidebar">
            <nav>
                <ul>
                    <li><a href = "/project/{{$project->idproject}}/members">Team</a></li>
                    <li><a href = "/project/{{$project->idproject}}/tasks">Tasks</a></li>
                    <li><a href="/logbook">Logbook</a></li>
                    <li><a href="/forum">Forum</a></li>
                </ul>
            </nav>
        </aside>
        <section id="project">
            <h2>{{$project->name}}</h2>
            <p>Category: {{$project->category}}</p>
            <line></line>
            <p>{{$project->description}}</p>
        </section>
    </div>
@endsection