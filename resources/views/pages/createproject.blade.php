@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('createproject') }}">
    {{ csrf_field() }}

    <label for="projectname">Project Name</label>
    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
    @if ($errors->has('name'))
      <span class="error">
          {{ $errors->first('name') }}
      </span>
    @endif

    <label for="category">Project Category</label>
    <select name="category" size="4">
        <option value ="not defined" default>Not defined</option>
        <option value ="business">Business</option>
        <option value ="product development">Product Development</option>
        <option value ="service development">Service Development</option>
        <option value ="research">Research</option>
        <option value ="management">Management</option>
    </select>


    <label for="projectdescription">Project Description</label>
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