@extends('layouts.app')

@section('title', $user->getUsername())

@section('content')
<section id="userprofile">

    <article class="image">
        <p>Image:</p>
        <img id="image" src="{{URL::asset('storage/profile/'.$user->getImage())}}" class="img-fluid mx-auto my-auto">
    </article>

    <section id="userinfo">
        <div class="row">
            <div class="col">
                <article class="username">
                    <p>{{$user->getUsername()}}</p>
                </article>
            </div>
            @if (!Auth::user()->getAdmin())
                <a href="/messages/{{request('id')}}"><button type="submit">Message User</button></a>
                @if (!Auth::user()->follows($user->getId()))
                    <form class="col" method="POST" action="{{route('follow', ['id' => request('id')])}}">
                        @method('POST')
                        {{ csrf_field() }}
                        <input id="iduser" type="hidden" name="iduser" value="{{ request('id') }}">
                        <button type="submit">Follow</button>
                    </form>
                @else
                    <form class="col" method="POST" action="{{route('unfollow', ['id' => request('id')])}}">
                        @method('DELETE')
                        {{ csrf_field() }}
                        <input id="iduser" type="hidden" name="iduser" value="{{ request('id') }}">
                        <button type="submit">Unfollow</button>
                    </form>
                @endif
            @endif
        </div>      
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

        <form method="POST" action="{{route('reportuser', ['id' => request('id')])}}">
            @method('POST')
            {{ csrf_field() }}
            <label for="reason">Reason</label>
            <input id="reason" type="text" name="reason" value="{{ old('reason') }}" required>
            @if ($errors->has('reason'))
            <span class="error">
                {{ $errors->first('reason') }}
            </span>
            @endif
            <input id="iduser" type="hidden" name="iduser" value="{{ request('id') }}">
            <button type="submit">Report User</button>
        </form>
    </section>
</section>
@endsection