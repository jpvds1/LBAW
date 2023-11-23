@extends('layouts.app')

@section('title', $user->getUsername())

@section('content')
<section id="userprofile">
    
    <article class="image">
    <p>Image:</p>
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
    </section>
</section>
@endsection
