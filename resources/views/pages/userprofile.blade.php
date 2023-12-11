@extends('layouts.app')

@section('title', $user->getUsername())

@section('content')
<section id="userprofile">

    <article class="image">
        <p>Image:</p>
        <img src="{{ $user->getImage() }}">
    </article>

    <section id="userinfo">
        <article class="username">
            <p>{{$user->getUsername()}}</p>
        </article>

        <article class="name">
            <p>{{$user->getName()}}</p>
        </article>

        <article class="email">
            <p>{{$user->getEmail()}}</p>
        </article>

        <article class="date_of_entry">
            <p>Entry Date:</p>
            <p>{{$user->getDateOfEntry()}}</p>
        </article>

        <article class="description">
            <p>Description:</p>
            <p>{{$user->getDescription()}}</p>
        </article>

        <form method="POST" action="{{route('reportuser', ['id' => request('id')])}}">
            @method('POST')
            {{ csrf_field() }}
            <label for="reason">Reason</label>
            <input id="reason" type="text" name="reason" value="{{ old('reason') }}" required>
            @if ($errors->has('reason'))
            <span class="error">
                {{ $errors->first('reason') }}
            </span>
            @endif
            <input id="iduser" type="hidden" name="iduser" value="{{ request('id') }}">
            <button type="submit">Report User</button>
        </form>
    </section>
</section>
@endsection