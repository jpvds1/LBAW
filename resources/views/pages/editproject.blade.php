@extends('layouts.app')

@section('title', $project->name)

@section('content')
<form method="POST"
    action="{{ route('editprojectpost', ['id' => $project->idproject])}}">
    @method('POST')
    {{ csrf_field() }}

    <label for="name">Name:</label>
    <input id="name" type="text" name="name" value="{{ $project->name }}" required autofocus>
    @if ($errors->has('name'))
    <span class="error">
        {{ $errors->first('name') }}
    </span>
    @endif
    <label for="description">Description:</label>
    <input id="description" type="text" name="description" value="{{ $project->description }}" required>
    @if ($errors->has('description'))
    <span class="error">
        {{ $errors->first('description') }}
    </span>
    @endif
    <label for="category">Category:</label>
    <select name="category">
        <option value="not defined" {{ $project->category === 'not defined' ? 'selected' : '' }}>Not defined</option>
        <option value="business" {{ $project->category === 'business' ? 'selected' : '' }}>Business</option>
        <option value="product development" {{ $project->category === 'product development' ? 'selected' : '' }}>Product Development</option>
        <option value="service development" {{ $project->category === 'service development' ? 'selected' : '' }}>Service Development</option>
        <option value="research" {{ $project->category === 'research' ? 'selected' : '' }}>Research</option>
        <option value="management" {{ $project->category === 'management' ? 'selected' : '' }}>Management</option>
    </select>
    
    <button type="submit">Edit</button>
</form>
@endsection