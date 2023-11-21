@extends('layouts.app')

@section('content')
<form method="POST" action="{{route('createtask', ['id' => request('id')])}}">
  {{ csrf_field() }}

    @include('partials.createtaskname')
    @include('partials.createtaskpriority')
    @include('partials.createtaskstatus')
    @include('partials.createtaskdescription')
    
    <button type="submit">
      Create
    </button>
</form>
@endsection