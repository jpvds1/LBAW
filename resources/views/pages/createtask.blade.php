@extends('layouts.app')

@section('content')
<h2>{{$project->name}}</h2>
<form method="POST" action="/project/{{$project->idproject}}/createtask">
  {{ csrf_field() }}

    <label for="taskname">Task Name</label>
    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
    @if ($errors->has('name'))
      <span class="error">
          {{ $errors->first('name') }}
      </span>
    @endif

    <label for="status">Task Status</label>
    <select name="status">
        <option value ="unfinished" default>Unfinished</option>
        <option value ="finished">Finished</option>
        <option value ="in progress">In Progress</option>
        <option value ="idle">Idle</option>
    </select>

    <label for="priority">Task Priority</label>
    <select name="priority">
        <option value ="low" default>Low</option>
        <option value ="medium">Medium</option>
        <option value ="high">High</option>
    </select>


    <label for="taskdescription">Task Description</label>
    <input id="description" type="text" name="description" value="{{ old('description') }}" required>
    @if ($errors->has('description'))
      <span class="error">
          {{ $errors->first('description') }}
      </span>
    @endif

    <button type="submit">
      Create
    </button>
</form>
@endsection