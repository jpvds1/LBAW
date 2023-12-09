@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="project-container">
    @include('partials.sidebar', ['id' => $project->idproject])
    <section id="project">
        <h2>{{$project->name}}</h2>
        @if (Auth::user()->getAdmin() == TRUE)
            <form method="POST" action="{{route('deleteproject', ['id' => $project->idproject])}}">
                @method('DELETE')
                {{ csrf_field() }}
                <input id="idproject" type="hidden" name="idproject" value="{{ $project->idproject }}">
                <button type="submit">Delete Project</button>
            </form>
        @endif
        @if ($project->isCoordinator(Auth::user()->getId()) == TRUE)
            <form method="POST" action="{{route('archiveproject', ['id' => $project->idproject])}}">
                @method('POST')
                {{ csrf_field() }}
                <input id="idproject" type="hidden" name="idproject" value="{{ $project->idproject }}">
                @if ($project->archived == TRUE)
                    <button type="submit">Unarchive Project</button>
                @else
                    <button type="submit">Archive Project</button>
                @endif
            </form>
        @else
            @if ($project->archived == TRUE)
                <p>Archived</p>
            @endif
        @endif
        <p>Category: {{$project->category}}</p>
        <line></line>
        <p>{{$project->description}}</p>
        @if (Auth::user()->getAdmin() == FALSE)
        <form method="POST" action="{{route('reportproject', ['id' => request('id')])}}">
            @method('POST')
            {{ csrf_field() }}
            <label for="reason">Reason</label>
            <input id="reason" type="text" name="reason" value="{{ old('reason') }}" required>
            @if ($errors->has('reason'))
            <span class="error">
                {{ $errors->first('reason') }}
            </span>
            @endif
            <input id="idproject" type="hidden" name="idproject" value="{{ request('id') }}">
            <button type="submit">Report Project</button>
        </form>
        @endif
    </section>
</div>
@endsection