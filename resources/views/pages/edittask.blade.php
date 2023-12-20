@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="border border-2 border-primary w-50 mx-auto p-4">
<form method="POST"
    action="{{ route('edittask', ['idproject' => request('idproject'), 'idtask' => request('idtask')])}}">
    {{ csrf_field() }}
    <h2 class="text-center">Edit Task</h2>
    <label for="name">Name</label>
    <input id="name" type="text" name="name" value="{{ $task->name }}" required autofocus>
    @if ($errors->has('username'))
    <span class="error">
        {{ $errors->first('username') }}
    </span>
    @endif



    <label for="priority">Task Priority</label>
    <select name="priority">
        <option value="low" {{ $task->priority == 'low' ? 'selected' : '' }}>Low</option>
        <option value="medium" {{ $task->priority == 'medium' ? 'selected' : '' }}>Medium</option>
        <option value="high" {{ $task->priority == 'high' ? 'selected' : '' }}>High</option>
    </select>

    <label for="status">Task Status</label>
    <select name="status" value="{{ $task->status }}">
        <option value="unfinished" {{ $task->status == 'unfinished' ? 'selected' : '' }}>Unfinished</option>
        <option value="finished" {{ $task->status == 'finished' ? 'selected' : '' }}>Finished</option>
        <option value="in progress" {{ $task->status == 'in progress' ? 'selected' : '' }}>In Progress</option>
        <option value="idle" {{ $task->status == 'idle' ? 'selected' : '' }}>Idle</option>
    </select>

    <label for="description">Description</label>
    <input id="description" type="text" name="description" value="{{ $task->description }}" required>
    @if ($errors->has('email'))
    <span class="error">
        {{ $errors->first('email') }}
    </span>
    @endif

    <div class="d-flex justify-content-end">
            <button type="submit" class="button btn-primary">
                Edit
            </button>
        </div>
</form>
</div>
@endsection