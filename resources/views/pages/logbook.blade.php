@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="team-container">
    @include('partials.sidebar', ['id' => $project->idproject])
    <div class="row">
        <h1>{{$project->name}}</h1>
    </div>
    <div class="row">
        <h3>Logbook</h3>
    </div>
</div>
@endsection
