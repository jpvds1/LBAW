@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="project-container">
    @include('partials.sidebar', ['id' => $project->idproject])
    <section id="project">
        <div class="row">
            <h2>{{$project->name}}</h2>
        </div>
        <div class="row">
            @if (Auth::user()->getAdmin() == TRUE)
                <form method="POST" action="{{route('deleteproject', ['id' => $project->idproject])}}">
                    @method('DELETE')
                    {{ csrf_field() }}
                    <input id="idproject" type="hidden" name="idproject" value="{{ $project->idproject }}">
                    <button type="submit">Delete Project</button>
                </form>
            @endif
        </div>
        <div class="row">
            @if ($project->isCoordinator(Auth::user()->getId()) == TRUE)
                <div class="col">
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
                </div>
                @if ($project->archived == FALSE)
                    <div class="col">
                        <form method="GET" action="{{route('editprojectget', ['id' => $project->idproject])}}">
                            <input id="idproject" type="hidden" name="idproject" value="{{ $project->idproject }}">
                            <button type="submit">Edit Project</button>
                        </form>
                    </div>
                @endif
            @else
                @if ($project->archived == TRUE)
                    <p>Archived</p>
                @endif
            @endif
        </div>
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