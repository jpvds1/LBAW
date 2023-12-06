@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <div class="project-container">
        @include('partials.sidebar', ['id' => $project->idproject])
        <section id="project">
            <h2>{{$project->name}}</h2>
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