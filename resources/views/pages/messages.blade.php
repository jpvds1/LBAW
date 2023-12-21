@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <div id="messages">
                <h2>DMs</h2>
                @foreach($users as $user)
                @include('partials.dmuser', ['user' => $user])
                @endforeach
            </div>
        </div>
        <div class="col">
        <div id="messages">
        @foreach($messages as $message)
            @include('partials.message', ['message' => $message])
        @endforeach
    </div>
    <form method="post" id="createmessageform" action="{{route('createmessage', ['id' => request('id')])}}">
        @csrf
        <input type="text" name="message" required>
        <input type="hidden" name="receiverid" value="{{request('id')}}">
        <button type="submit">Create</button>
    </form> 
        </div>
    </div>
</div>
@endsection
