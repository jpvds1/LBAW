@extends('layouts.app')

@section('title', $user->getName())

@section('content')

<section id="userprofile">

    <article class="image">
        <img id="image" src="{{URL::asset('storage/profile/'.$user->getImage())}}" class="img-fluid mx-auto my-auto">
    </article>

    <section id="userinfo">

        <article class="top">
            <article class="username">
                <p>{{$user->username}}</p>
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
            <p>{{$user->name}}</p>
        </article>

        <article class="email">
            <p>{{$user->email}}</p>
        </article>
        @if (Auth::user()->admin)
        <article class="id_user">
            <p>ID User:</p>
            <p>{{$user->iduser}}</p>
        </article>
        @endif

        <div class="row">
            <article class="col">
                <a href="/user/{{request('id')}}/followers" class="text-dark"><p>Followers</p></a>
                <p>{{$user->followers->count()}}</p>
            </article>
            <article class="col">
                <a href="/user/{{request('id')}}/following" class="text-dark"><p>Follows</p></a>
                <p>{{$user->following->count()}}</p>
            </article>
        </div>

        <article class="date_of_entry">
            <p>Entry Date:</p>
            <p>{{$user->date_of_entry}}</p>
        </article>

        <article class="date_of_birth">
            <p>Date of Birth:</p>
            <p>{{$user->date_of_birth}}</p>
        </article>

        <article class="description">
            <p>Description:</p>
            <p>{{$user->description}}</p>
        </article>

        @if ($user->getBlocked() == TRUE)
        <article class="blocked fs-1">
            <p>Blocked</p>
        </article>
        @endif

    </section>
</section>

@endsection