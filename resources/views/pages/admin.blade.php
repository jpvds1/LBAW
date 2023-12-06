@extends('layouts.app')

@section('content')
<section id="admin">
    <a href="/reports"><button type="submit">Reports</button></a>
    
    <div id="user-search">
        
        <div class= "top">
            <h2>All Users</h2>
            <label for="searchQuery">Search:</label>
            <input type="text" id="searchUser" name="searchUser" placeholder="Enter your search query">
        </div>

        <section
            id="resultSearchUser">
        </section>
    </div>
        
    <div id="project-search">
        <div class= "top">
            <h2>All Projects</h2>
            <label for="searchQuery">Search:</label>
            <input type="text" id="searchProject" name="searchProject" placeholder="Enter your search query">
        </div>

        <section
            id="resultSearchProject">
        </section>
    </div>
</section>
@endsection