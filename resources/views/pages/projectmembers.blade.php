@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="team-container">
    @include('partials.sidebar', ['id' => $project->idproject])
    <section id="team">
        <h2>{{$project->name}}</h2>
        @if (Auth::user()->getAdmin() == FALSE)
        <form method="POST" action="{{route('leaveproject', ['idproject' => $project->idproject])}}">
            @method('POST')
            {{ csrf_field() }}
            <button type="submit">Leave Project</button>
        </form>
        @endif
        <h3>All Members</h3>
        <article class="team_members">
            @if ($project->users->count() > 0)
            @foreach ($project->users as $member)
            @if ($project->isCoordinator(Auth::user()->getId()) && $project->archived == FALSE)
            @include('partials.projectmemberviewcoordinator', ['member' => $member, 'project' => $project])
            @else
            @include('partials.projectmember', ['member' => $member, 'project' => $project])
            @endif
            @endforeach
            @else
            <p>No members found for this project.</p>
            @endif
        </article>
        @if ($project->isCoordinator(Auth::user()->getId()) && $project->archived == FALSE)
        <div id="member-search">

            <div class="top">
                <h2>Add User:</h2>
            </div>
            <article class="add_m_search">
                <label for="searchQuery">Search:</label>
                <input type="text" id="searchMember" name="searchMember" placeholder="Enter your search query">
            </article>
        </div>
        @endif

        <section id="resultSearchMember">
        </section>
</div>
</section>
@endsection