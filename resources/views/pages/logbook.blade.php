@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="container-fluid">
    <div class="col">
        @include('partials.sidebar', ['id' => $project->idproject])
    </div>
    <div style="margin-left: 10%" class="col d-flex flex-column">
        <div class="row">
            <h2>{{$project->name}}</h2>
        </div>
        <div>
            <h3>Logbook</h3>
        </div>
        <div class="row">
            @foreach ($project->logbooksOrdered() as $action)
                @include ('partials.logbookaction', ['action' => $action])
            @endforeach
        </div>
    </div>
</div>
@endsection
