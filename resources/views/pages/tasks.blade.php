@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="task-container">
    @include('partials.sidebar', ['id' => $project->idproject])
    <section id="tasks">
    <article class= "top_task">
    <h2>{{$project->name}}</h2>
    <a class="create_button" href="{{route('createtask', ['id' => $project->idproject])}}">Create Task</a>
    </article>
    <article class="task_inf">
    <h2>All Tasks</h2>

    @if ($project->tasks->count() > 0)
        @foreach ($project->tasks as $task)
        <article class="task_border">
            @include('partials.task', ['task' => $task, 'project' => $project])
        </article>
        @endforeach
    @else
        <p>No tasks found for this project.</p>
    @endif
    </article>
    </section>
</div>
@endsection
