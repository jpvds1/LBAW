@extends('layouts.app')

@section('content')
<a href="/user/{{Auth::user()->getId()}}/following">Following</a>
<p>Followers</p>
@foreach($followers as $follower)
<a href="/user/{{ $follower->getFollower()->getId() }}">
    <p class="text-dark">{{ $follower->getFollower()->getName() }}</p>
</a>
@endforeach
@endsection