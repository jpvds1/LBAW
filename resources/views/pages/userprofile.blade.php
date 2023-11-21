@extends('layouts.app')

@section('title', $user->username)

@section('content')
    <h3>Username:</h3>
    <h4>{{$user->username}}</h4>
    <h3>Name:</h3>
    <h4>{{$user->name}}</h4>
    <h3>Description:</h3>
    <h4>{{$user->description}}</h4>
    <h3>Entry Date:</h3>
    <h4>{{$user->date_of_entry}}</h4>
    @if($edit == TRUE)
        <a href="/editprofile/{{$user->getId()}}"><button type="submit">Edit Profile</button></a>
    @endif
@endsection
