@extends('layouts.app')

@section('content')
<div class="mx-auto">
    <h2 class="text-center">{{ $user->getName() }}</h2>
    <div class="btn-group w-50 start-50 translate-middle-x" role="group" aria-label="Basic radio toggle button group">
        <input type="radio" class="btn-check" name="btnradio" id="btnradio1" autocomplete="off" disabled>
        <label class="btn btn-outline-primary-checked" for="btnradio1">Followers</label>

        
        <input type="radio" class="btn-check" name="btnradio" id="btnradio2" autocomplete="off" disabled>
        <label class="btn btn-outline-primary" for="btnradio2">Following</label>
    </div>

    <div class="w-50 mx-auto shadow min-height-follow d-flex">
        <div class="w-50 border-end min-height-follow">
        @foreach($followers as $follower)

            <a href="/user/{{ $follower->getFollower()->getId() }}">
                <p class="text-dark p-4 mb-0 pb-0 text-center follow_hover">{{ $follower->getFollower()->getName() }}</p>
            </a>
        @endforeach
        </div>
        <div class="w-50 ms-auto min-height-follow">
        @foreach($following as $followed)
        <a href="/user/{{$followed->getFollowed()->getId() }}">
            <p class="text-dark p-4 mb-0 pb-0 text-center follow_hover">{{ $followed->getFollowed()->getName() }}</p>
        </a>    
        @endforeach
    </div>
    

</div>
@endsection
