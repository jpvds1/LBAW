@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <h2>{{$project->name}}</h2>
    <h2>All Members</h2>

    @if ($project->users->count() > 0)
        @foreach ($project->users as $member)
            @include('partials.projectmember', ['member' => $member, 'project' => $project])
        @endforeach
    @else
        <p>No members found for this project.</p>
    @endif
@endsection

