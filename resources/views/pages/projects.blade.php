@extends('layouts.app')

@section('content')
    <a href="/createproject">Create Project</a>
    <h2>All Projects</h2>

    @if ($projects->count() > 0)
        @foreach ($projects as $project)
            @include('partials.project', ['project' => $project])
        @endforeach
    @else
        <p>No projects found for this user.</p>
    @endif
@endsection
