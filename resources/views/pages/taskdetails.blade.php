@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <section id="task">
        @include('partials.taskdetails', ['task' => $task, 'project' => $project])
        @if ($task->assignments->count() > 0)
            @foreach ($task->assignments as $assignment)
                @include('partials.assigned', ['assignment' => $assignment])
            @endforeach
        @else
            <p>No one is assigned to this task.</p>
        @endif
        @if ($task->idauthor == Auth::user()->iduser || $task->isUserAssigned(Auth::user()->iduser))
            @include('partials.assignmember', ['task' => $task])
        @endif
        <h4>Comments:</h4>
        @if ($task->comments->count() > 0)
            @foreach ($task->comments as $comment)
                @include('partials.comment', ['comment' => $comment])
            @endforeach
        @else
            <p>No comments found for this task.</p>
        @endif
        @include('partials.commentform', ['task' => $task, 'project' => $project])
    </section>
@endsection