@extends('layouts.app')

@section('title', $user->getUsername())

@section('content')
<section id="userprofile">
    
    <article class="image">
    <h3>Image:</h3>
    </article>

    <section id="userinfo">
    <article class="username">
    <h3>Username:</h3>
    <h4>{{$user->getUsername()}}</h4>
    </article>

    <article class="name">
    <h3>Name:</h3>
    <h4>{{$user->getName()}}</h4>
    </article>

    <article class="email">
    <h3>Email:</h3>
    <h4>{{$user->getEmail()}}</h4>
    </article>

    <article class="date_of_entry">
    <h3>Entry Date:</h3>
    <h4>{{$user->getDateOfEntry()}}</h4>
    </article>

    <article class="description">
    <h3>Description:</h3>
    <h4>{{$user->getDescription()}}</h4>
    </article>
    </section>
</section>
@endsection
