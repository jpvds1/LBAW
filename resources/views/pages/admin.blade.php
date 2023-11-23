@extends('layouts.app')

@section('content')
<section id="admin">
    
    <div id="user-search">
        
    <div class= "top">
    <!--<form action="/search" method="get">
    <label for="searchType">Search for:</label>
    <select id="searchType" name="type">
        <option value="users">Users</option>
        <option value="projects">Projects</option>
    </select>-->
    <h2>All Users</h2>
    <form action="/search" method="get">
    {{ csrf_field() }}
    <label for="searchQuery">Search:</label>
    <input type="text" id="searchQuery" name="search" placeholder="Enter your search query">

    <button class="search_button" type="submit">Search</button>
    </form>
    </div>

    <a href="/searchtest"><button type="submit">SearchTest</button></a>
    

    @if ($users->count() > 0)
        @foreach ($users as $user)
        
        <article class="user_display">
            @include('partials.user', ['user' => $user])
        </article>
        @endforeach
    @else
        <p>No users found.</p>
    @endif
    
    </div>
    
    <div id="project-search">
        <div class= "top">
        <h2>All Projects</h2>
        <form action="/search" method="get">
        <label for="searchQuery">Search:</label>
        <input type="text" id="searchQuery" name="q" placeholder="Enter your search query">

        <button class="search_button" type="submit">Search</button>
        </div>
    @if ($projects->count() > 0)
        @foreach ($projects as $project)
            <article class="project">
            @include('partials.project', ['project' => $project])
            </article>
        @endforeach
    @else
        <p>No projects found.</p>
    @endif
    </div>
</section>
@endsection