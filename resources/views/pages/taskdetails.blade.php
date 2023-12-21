@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div>
    @include('partials.sidebar', ['id' => $project->idproject])
    <section id="task_details">
        @include('partials.taskdetails', ['task' => $task, 'project' => $project])
        <article class="t_members add_space border-start border-3 border-primary">
            @if ($task->assignments->count() > 0)
            @foreach ($task->assignments as $assignment)
            @include('partials.assigned', ['assignment' => $assignment])
            @endforeach
            @else
            <p class="p-2">No one is assigned to this task.</p>
            @endif
        </article>
        <article class="p-4 pt-0 pb-0 add_space border-start border-3 border-primary">
            @if (($task->idauthor == Auth::user()->iduser || $task->isUserAssigned(Auth::user()->iduser)) && $project->archived == FALSE)
            @include('partials.assignmember', ['task' => $task])
            @endif
        </article>

        <article class="t_comment">
            <h4 class="m-5">Comments:</h4>
            @if ($task->comments->count() > 0)
            @foreach ($task->comments as $comment)
            @include('partials.comment', ['comment' => $comment])
            @endforeach
            @else
            <p class="add_space border-start border-3 border-primary p-3 pt-0 pb-0">No comments found for this task.</p>
            @endif
            @if ($project->archived == FALSE && Auth::user()->getAdmin() == FALSE)
                <article class="d-flex flex-column">
                    @include('partials.commentform', ['task' => $task, 'project' => $project])
                </article>
            @endif
        </article>
    </section>
</div>
@endsection