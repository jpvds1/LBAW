@extends('layouts.app')

@section('content')

    <form action="/search" method="get">
    <label for="searchType">Search for:</label>
    <select id="searchType" name="type">
        <option value="users">Users</option>
        <option value="projects">Projects</option>
    </select>

    <label for="searchQuery">Search:</label>
    <input type="text" id="searchQuery" name="q" placeholder="Enter your search query">

    <button type="submit">Search</button>
    </form>
    
    <h2>All Users</h2>

    @if ($users->count() > 0)
        @foreach ($users as $user)
            @include('partials.user', ['user' => $user])
        @endforeach
    @else
        <p>No users found.</p>
    @endif

    <h2>All Projects</h2>

    @if ($projects->count() > 0)
        @foreach ($projects as $project)
            @include('partials.project', ['project' => $project])
        @endforeach
    @else
        <p>No projects found.</p>
    @endif
@endsection