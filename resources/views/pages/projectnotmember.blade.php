@extends('layouts.app')

@section('title', $project->name)

@section('content')
<div class="container-fluid">
    <section id="project">
        <div class="row">
            <div class="col">
                <h2>{{$project->name}}</h2>
            </div>
            <div class="col">
                <form method="POST" action="{{route('addmember', ['idproject' => $project->idproject, 'iduser' => Auth::user()->getId()])}}">
                    @method('POST')
                    {{ csrf_field() }}
                    <button type="submit">Join</button>
                </form>
            </div>
        </div>
        <div class="row">
            @if ($project->archived == TRUE)
                <p>Archived</p>
            @endif
        </div>
        <p>Category: {{$project->category}}</p>
        <line></line>
        <p>{{$project->description}}</p>
        @if (Auth::user()->getAdmin() == FALSE)
        <form method="POST" action="{{route('reportproject', ['id' => $project->getId()])}}">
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