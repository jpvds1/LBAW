@extends('layouts.app')

@section('title', $user->name)

@section('content')
    <section id="user">
        <h2>{{$user->name}}</h2>
        <p>{{$user->iduser}}</p>
        <p>{{$user->username}}</p>
        <p>{{$user->name}}</p>
        <p>{{$user->email}}</p>
        <p>{{$user->date_of_entry}}</p>
        <p>{{$user->date_of_birth}}</p>
        <p>{{$user->image}}</p>
        <p>{{$user->sex}}</p>
        @if($admin == TRUE and $edit == FALSE)
        <button type="submit">Ban</button>
        @elseif($edit == TRUE)
        <a href="/editprofile"><button type="submit">Edit Profile</button></a>
    @endif
    </section>
@endsection