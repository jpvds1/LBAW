@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="col">
        @include('partials.sidebar', ['id' => $project->idproject])
    </div>
    <div style="margin-left: 10%" class="col d-flex flex-column">
        <div class="row">
            <h1>{{$project->name}}</h1>
        </div>
        <div class="row">
            <h3>Checklist</h3>
        </div>
        <div class="row" style="margin-left: 1%">
            @foreach ($project->tasks as $task)
                @include ('partials.checklisttask', ['task' => $task])
            @endforeach
        </div>
    </div>
</div>
@endsection