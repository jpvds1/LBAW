@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="task-container d-flex p-4">
    @include('partials.sidebar', ['id' => $project->idproject])
    <section id="tasks">
        <article class="top_task d-flex flex-row">
            <h2 class="text-primary">{{$project->name}}</h2>
            @if ($project->archived == FALSE && Auth::user()->getAdmin() == FALSE)
                <a class="button btn-primary button_letter ms-auto" href="{{route('createtask', ['id' => $project->idproject])}}">Create Task</a>
            @endif
        </article>
        <article class="task_inf mt-4">
            @include('partials.tasksearch', ['tasks' => $tasks, 'project' => $project])
        </article>
    </section>
</div>
@endsection