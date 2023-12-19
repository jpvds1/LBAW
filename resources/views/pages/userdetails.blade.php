@extends('layouts.app')

@section('title', $user->getName())

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <section id="userprofile" class="d-grid align-items-start">

                <article class="image h-100 text-center p-4 bg-light d-flex flex-column">
                    <img id="image" src="{{ $user->getImage() }}" class="img-fluid mx-auto my-auto">
                    <div class="row mt-auto">
                        <article class="col ">
                            <a href="/user/{{request('id')}}/followers" class="text-dark">
                                <p>Followers</p>
                            </a>
                            <p>{{$user->followers->count()}}</p>
                        </article>
                        <article class="col">
                            <a href="/user/{{request('id')}}/following" class="text-dark">
                                <p>Follows</p>
                            </a>
                            <p>{{$user->following->count()}}</p>
                        </article>
                    </div>
                </article>

                <section id="userinfo" class="bg-tertiary p-5 min-height-30em">

                    <article class="d-flex justify-content-between align-items-center">
                        <p class="profile_name">{{$user->username}}</p>
                        <div class="d-flex flex-row g-3">
                            @if(Auth::user()->admin and $edit == FALSE)
                            @if($user->getBlocked() == TRUE)
                            <form method="POST" action="/user/{{request('id')}}/unblock">
                                @method('DELETE')
                                {{ csrf_field() }}
                                <input id="iduser" type="hidden" name="iduser" value="{{ $user->getId() }}">
                                <button type="submit" class="button btn-primary button_letter">Unblock</button>
                                
                            </form>
                            </div>
                            @else
                            <form method="POST" action="/user/{{request('id')}}/block">
                                @method('POST')
                                {{ csrf_field() }}
                                <input id="iduser" type="hidden" name="iduser" value="{{ $user->getId() }}">
                                <input id="reason" type="text" name="reason" value="{{ old('reason') }}" required class="border-primary">
                                <button type="submit" class="button btn-primary button_letter">Block</button>
                            </form>
                            @endif
                            @elseif($edit == TRUE)
                            <form method="POST" action="{{route('deleteprofile')}}">
                                @method('POST')
                                {{ csrf_field() }}
                                <button type="submit" class="btn btn-danger m-3 mt-0 button_letter">Delete Profile</button>
                            </form>
                            <a href="/editprofile"><button type="submit" class="button btn-primary button_letter m-3 mt-0">Edit
                                    Profile</button></a>
                            @endif
                        </div>
                    </article>

                    <article class="relevant">
                        <p class="bigger_letter mb-0">{{$user->name}}</p>
                        <p class="bigger_letter">{{$user->email}}</p>
                    </article>

                    @if (Auth::user()->admin)
                    <article class="d-flex flex-row g-1">
                        <p>ID User: {{$user->iduser}}</p>
                    </article>
                    @endif
                    <article class="dates">
                        <p>Entry Date: {{$user->date_of_entry}}</p>
                        <p>Date of Birth: {{$user->date_of_birth}}</p>
                    </article>

                    <article class="description bigger_letter">
                        <p>Description:</p>
                        <p class="mt-0">{{$user->description}}</p>
                    </article>

                    @if ($user->getBlocked() == TRUE)
                    <article class="blocked text-decoration-underline fs-1">
                        <p>Blocked</p>
                    </article>
                    @endif

                </section>
            </section>
        </div>
    </div>
</div>
@endsection