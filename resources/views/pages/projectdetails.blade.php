@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="container-flui">
    <div class="row">
        @include('partials.sidebar', ['id' => $project->idproject])
        <section id="project" class="d-flex flex-column">
            <div class="d-flex flex-row justify-content-left">
                <h2 class="text-primary">{{$project->name}}</h2>
                <div class="d-flex flex-row ms-auto">
                    @if (Auth::user()->getAdmin() == TRUE)
                        <form method="POST" action="{{route('deleteproject', ['id' => $project->idproject])}}">
                            @method('DELETE')
                            {{ csrf_field() }}
                            <input id="idproject" type="hidden" name="idproject" value="{{ $project->idproject }}">
                            <button type="submit" class="button btn-danger m-5 mr-0 mt-0">Delete Project</button>
                        </form>
                    @endif

                    @if ($project->isCoordinator(Auth::user()->getId()) == TRUE)
                        <form method="POST" action="{{route('archiveproject', ['id' => $project->idproject])}}">
                            @method('POST')
                            {{ csrf_field() }}
                            <input id="idproject" type="hidden" name="idproject" value="{{ $project->idproject }}">
                            @if ($project->archived == TRUE)
                                <button type="submit" class="button btn-primary m-5 mr-0 mt-0">Unarchive Project</button>
                            @else
                                <button type="submit" class="button btn-primary m-5 mt-0">Archive Project</button>
                            @endif
                        </form>

                        @if ($project->archived == FALSE)
                            <form method="GET" action="{{route('editprojectget', ['id' => $project->idproject])}}">
                                <input id="idproject" type="hidden" name="idproject" value="{{ $project->idproject }}">
                                <button type="submit" class="button btn-primary m-5 mt-0">Edit Project</button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>

            <div class="d-flex flex-column">
            @if ($project->archived == TRUE)
                            <p class="bigger_letter">Archived</p>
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
                            <span class="error">{{ $errors->first('reason') }}</span>
                        @endif
                        <input id="idproject" type="hidden" name="idproject" value="{{ request('id') }}">
                        <button type="submit" class="button btn-secondary">Report Project</button>
                    </form>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
