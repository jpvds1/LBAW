@extends('layouts.app')

@section('content')
<a href="/user/{{Auth::user()->getId()}}/followers">Followers</a>
<p>Following</p>
@foreach($followings as $followed)
<a href="/user/{{ $followed->getFollowed()->getId() }}">
    <p class="text-dark">{{ $followed->getFollowed()->getName() }}</p>
</a>
@endforeach
@endsection