@extends('layouts.app')

@section('content')

    <form method="POST" action="{{route('oauthregister')}}">
        @csrf

        <label for="username"> Username:</label>
        <input placeholder="Pick a Username" type="text" name="username" required>
        <input type="hidden" name="name" value="{{$name}}">
        <input type="hidden" name="idGoogle" value="{{$idGoogle}}">
        <input type="hidden" name="idGithub" value="{{$idGithub}}">
        <input type="hidden" name="email" value="{{$email}}">
        <article class="birth">
            <label for="date_of_birth">Date of Birth</label>
            <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required>
            @if ($errors->has('date_of_birth'))
            <span class="error">
                {{ $errors->first('date_of_birth') }}
            </span>
            @endif
        </article>
        <button type="submit">Submit</button>
    </form>

@endsection