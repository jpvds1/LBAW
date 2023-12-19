@extends('layouts.app')

@section('title', $user->getUsername())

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
                    <article class="d-flex flex-column justify-content-between align-items-left">
                        <div class="d-flex flex-row">
                            <p class="profile_name">{{$user->getUsername()}}</p>
                            <div class="d-flex flex-row g-3 ms-auto">
                                @if (!Auth::user()->getAdmin())
                                <a href="/messages/{{request('id')}}"><button type="submit"
                                        class="button btn-primary button_letter ">Message User</button></a>
                                @if (!Auth::user()->follows($user->getId()))
                                <form class="col" method="POST" action="{{route('follow', ['id' => request('id')])}}">
                                    @method('POST')
                                    {{ csrf_field() }}
                                    <input id="iduser" type="hidden" name="iduser" value="{{ request('id') }}">
                                    <button type="submit"
                                        class="button btn-primary m-3 mt-0 button_letter">Follow</button>
                                </form>
                                @else
                                <form class="col" method="POST" action="{{route('unfollow', ['id' => request('id')])}}">
                                    @method('DELETE')
                                    {{ csrf_field() }}
                                    <input id="iduser" type="hidden" name="iduser" value="{{ request('id') }}">
                                    <button type="submit"
                                        class="button btn-primary m-3 mt-0 button_letter">Unfollow</button>
                                </form>
                                @endif
                                @endif
                            </div>
                        </div>
                    </article>
                    <article class="relevant">
                        <p class="bigger_letter mb-0">{{$user->name}}</p>
                        <p class="bigger_letter">{{$user->email}}</p>
                    </article>

                    <article class="date_of_entry">
                        <p>Entry Date: {{$user->date_of_entry}}</p>
                    </article>

                    <article class="description bigger_letter">
                        <p>Description:</p>
                        <p class="mt-0">{{$user->description}}</p>
                    </article>

                    <form method="POST" action="{{route('reportuser', ['id' => request('id')])}}">
                        @method('POST')
                        {{ csrf_field() }}
                        <label for="reason">Reason</label>
                        <input id="reason" type="text" name="reason" value="{{ old('reason') }}" required class="border-primary">
                        @if ($errors->has('reason'))
                        <span class="error">
                            {{ $errors->first('reason') }}
                        </span>
                        @endif
                        <input id="iduser" type="hidden" name="iduser" value="{{ request('id') }}">
                        <button type="submit" class="button btn-secondary">Report User</button>
                    </form>

                </section>
            </section>
            @endsection