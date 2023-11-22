@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="team-container">
    @include('partials.sidebar', ['id' => $project->idproject])
    <section id="team">
    <h2>{{$project->name}}</h2>
    <h3>All Members</h3>
    <article class="team_members">
    @if ($project->users->count() > 0)
        @foreach ($project->users as $member)
            @if ($project->isCoordinator(Auth::user()->getId()))
                @include('partials.projectmemberviewcoordinator', ['member' => $member, 'project' => $project])
            @else
                @include('partials.projectmember', ['member' => $member, 'project' => $project])
            @endif
        @endforeach
    @else
        <p>No members found for this project.</p>
    @endif
    </article>
    </section>
</div>
@endsection

