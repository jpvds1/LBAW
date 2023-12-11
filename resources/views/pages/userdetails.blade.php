@extends('layouts.app')

@section('title', $user->getName())

@section('content')

<section id="userprofile">

    <article class="image">
        <img src="{{ $user->getImage() }}">
    </article>

    <section id="userinfo">

        <article class="top">
            <article class="username">
                <p>{{$user->getUsername()}}</p>
            </article>

            @if(Auth::user()->admin and $edit == FALSE)
            @if($user->getBlocked() == TRUE)
            <form method="POST" action="/user/{{request('id')}}/unblock">
                @method('DELETE')
                {{ csrf_field() }}
                <input id="iduser" type="hidden" name="iduser" value="{{ $user->getId() }}">
                <button type="submit">Unblock</button>
            </form>
            @else
            <form method="POST" action="/user/{{request('id')}}/block">
                @method('POST')
                {{ csrf_field() }}
                <input id="iduser" type="hidden" name="iduser" value="{{ $user->getId() }}">
                <input id="reason" type="text" name="reason" value="{{ old('reason') }}" required>
                <button type="submit">Block</button>
            </form>
            @endif
            @elseif($edit == TRUE)
            <form method="POST" action="{{route('deleteprofile')}}">
                @method('POST')
                {{ csrf_field() }}
                <button type="submit">Delete Profile</button>
            </form>
            <a href="/editprofile"><button type="submit">Edit Profile</button></a>
            @endif
        </article>

        <article class="name">
            <p>{{$user->getName()}}</p>
        </article>

        <article class="email">
            <p>{{$user->getEmail()}}</p>
        </article>

        <article class="id_user">
            <p>ID User:</p>
            <p>{{$user->getId()}}</p>
        </article>

        <article class="date_of_entry">
            <p>Entry Date:</p>
            <p>{{$user->getDateOfEntry()}}</p>
        </article>

        <article class="date_of_birth">
            <p>Date of Birth:</p>
            <p>{{$user->getDateOfBirth()}}</p>
        </article>

        <article class="description">
            <p>Description:</p>
            <p>{{$user->getDescription()}}</p>
        </article>

    </section>
</section>

@endsection