@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <section class="border border-2 border-tertiary p-4 w-75 mx-auto">
        <div class="row">
            <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>{{$project->name}}</h2>
                    <form method="POST" action="{{route('addmember', ['idproject' => $project->idproject, 'iduser' => Auth::user()->getId()])}}">
                        @method('POST')
                        {{ csrf_field() }}
                        <button type="submit" class="button btn-primary">Join</button>
                    </form>
                </div>
                <div class="row">
                    @if ($project->archived == TRUE)
                        <p>Archived</p>
                    @endif
                </div>
                <p>Category: {{$project->category}}</p>
                <hr>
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
                        <button type="submit" class="button btn-secondary">Report Project</button>
                    </form>
                @endif
            </div>
            <div class="col-md-6 border-start">
                <section class="p-4">
                    <h4>Project Creator</h4>
                    <p>{{$project->getAuthor()->getName()}}</p>
                    <h4>Project Coordinators</h4>
                    <p>
                        @foreach ($project->getCoordinators() as $coordinator)
                            {{$coordinator->getUser()->getName()}}
                        @endforeach
                    </p>
                </section>
            </div>
        </div>
    </section>
@endsection
