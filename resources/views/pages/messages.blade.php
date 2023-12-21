@extends('layouts.app')

@section('content')
<div class="d-flex flex-row">
    <div class="d-flex flex-row">
        <div class="d-flex flex-column p-4 border-end min-height-dm">
            <div id="messages">
                <h2>DMs</h2>
                @foreach($users as $user)
                <div class="border-bottom pt-2">
                    @include('partials.dmuser', ['user' => $user])
                </div>
                @endforeach
            </div>
        </div>
        <div class="col">
            <div id="messages">
                @foreach($messages as $message)
                @include('partials.message', ['message' => $message])
                @endforeach
            </div>
            <div class="d-flex flex-row">
                <form method="post" id="createmessageform" action="{{route('createmessage', ['id' => request('id')])}}">
                    @csrf
                    <input type="text" name="message" required>
                    <input type="hidden" name="receiverid" value="{{request('id')}}">
                    <button type="submit" class="button btn-primary">Create</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection