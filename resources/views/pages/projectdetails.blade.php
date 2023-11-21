@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <section id="project">
        <p>{{$project->description}}</p>
    </section>
@endsection