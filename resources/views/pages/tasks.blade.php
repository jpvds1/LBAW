@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="task-container">
    @include('partials.sidebar', ['id' => $project->idproject])
    <section id="tasks">
        <article class="top_task">
            <h2>{{$project->name}}</h2>
            @if ($project->archived == FALSE && Auth::user()->getAdmin() == FALSE)
                <a class="create_button" href="{{route('createtask', ['id' => $project->idproject])}}">Create Task</a>
            @endif
        </article>
        <article class="task_inf">
            @include('partials.tasksearch', ['tasks' => $tasks, 'project' => $project])
        </article>
    </section>
</div>
@endsection