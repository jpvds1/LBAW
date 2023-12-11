@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="task-details-container">
    @include('partials.sidebar', ['id' => $project->idproject])
    <section id="task_details">
        @include('partials.taskdetails', ['task' => $task, 'project' => $project])
        <article class="t_members">
            @if ($task->assignments->count() > 0)
            @foreach ($task->assignments as $assignment)
            @include('partials.assigned', ['assignment' => $assignment])
            @endforeach
            @else
            <p class="not_found">No one is assigned to this task.</p>
            @endif
        </article>
        <article class="assign_member">
            @if (($task->idauthor == Auth::user()->iduser || $task->isUserAssigned(Auth::user()->iduser)) && $project->archived == FALSE)
            @include('partials.assignmember', ['task' => $task])
            @endif
        </article>

        <article class="t_comment">
            <h4>Comments:</h4>
            @if ($task->comments->count() > 0)
            @foreach ($task->comments as $comment)
            @include('partials.comment', ['comment' => $comment])
            @endforeach
            @else
            <p class="not_found">No comments found for this task.</p>
            @endif
            @if ($project->archived == FALSE && Auth::user()->getAdmin() == FALSE)
                <article class="comment_form">
                    @include('partials.commentform', ['task' => $task, 'project' => $project])
                </article>
            @endif
        </article>
    </section>
</div>
@endsection