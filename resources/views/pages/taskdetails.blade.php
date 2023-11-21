@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <section id="project">
        @include('partials.taskdetails', ['task' => $task])
        @if ($task->comments->count() > 0)
            @foreach ($task->comments as $comment)
                @include('partials.comment', ['comment' => $comment])
            @endforeach
        @else
            <p>No comments found for this task.</p>
        @endif
    </section>
@endsection