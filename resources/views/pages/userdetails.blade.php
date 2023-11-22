@extends('layouts.app')

@section('title', $user->name)

@section('content')

    <section id="userprofile">
        
        <article class="image">
        <p>{{$user->image}}</p>
        </article>

        <section id="userinfo">
            
        <article class="top">
        <article class="username">
        <p>{{$user->username}}</p>
        </article>

        @if(Auth::user()->admin and $edit == FALSE)
            @if($user->blocked == TRUE)
            <form method="POST" action="/user/{{request('id')}}/unblock">
                @method('POST')
                {{ csrf_field() }}
                <button type="submit">Unblock</button>
            </form>
            @else
            <form method="POST" action="/user/{{request('id')}}/block">
                @method('POST')
                {{ csrf_field() }}
                <button type="submit">Block</button>
            </form>
            @endif
        @elseif($edit == TRUE)
        <a href="/editprofile"><button type="submit">Edit Profile</button></a>
        @endif
        </article>

        <article class="name">
        <p>{{$user->name}}</p>
        </article>

        <article class="email">
        <p>{{$user->email}}</p>
        </article>
        
        <article class="id_user">
        <p>ID User:</p>
        <p>{{$user->iduser}}</p>
        </article>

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
    
        </section>
    </section>

@endsection
