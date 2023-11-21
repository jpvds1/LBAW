@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <h2>{{$project->name}}</h2>
    <a href="{{route('createtask', ['id' => $project->idproject])}}">Create Task</a>
    <h2>All Tasks</h2>

    @if ($project->tasks->count() > 0)
        @foreach ($project->tasks as $task)
            @include('partials.task', ['task' => $task, 'project' => $project])
        @endforeach
    @else
        <p>No tasks found for this project.</p>
    @endif
@endsection
