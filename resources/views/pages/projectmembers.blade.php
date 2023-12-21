@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="d-flex">
    @include('partials.sidebar', ['id' => $project->idproject])
    <section id="team" class="w-100 p-1">
        <div class="d-flex flex-row justify-content-between">
            <h2>{{$project->name}}</h2>
            @if (Auth::user()->getAdmin() == FALSE)
            <form method="POST" action="{{route('leaveproject', ['idproject' => $project->idproject])}}">
                @method('POST')
                {{ csrf_field() }}
                <button type="submit" class="button btn-primary button_letter">Leave Project</button>
            </form>
            @endif
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <h3>All Members</h3>
                <article>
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
            </div>
            <div class="col-md-6">
                @if ($project->isCoordinator(Auth::user()->getId()) && $project->archived == FALSE)
                <div id="member-search">
                    <div class="top">
                        <h2>Invite User:</h2>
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
        </div>
    </section>
</div>
@endsection
