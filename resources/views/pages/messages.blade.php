@extends('layouts.app')

@section('content')
<div class="d-flex flex-row">
    <div class="col-md-1 d-flex flex-column p-4 ms-3 border-end min-height-dm width-dms position-relative">
        <div>
            <h2>DMs</h2>
            @foreach($users as $user)
            <div class="border-bottom border-top pt-2">
                @include('partials.dmuser', ['user' => $user, 'users' => $users])
            </div>
            @endforeach
        </div>
    </div>
    <div class="col-md-10 d-flex flex-column">
        <form method="post" id="createmessageform"
            action="{{ route('createmessage', ['id' => request('id')]) }}" class="mb-3">
            @csrf
            <div class="input-group p-4">
                <input type="text" name="message" class="form-control button_letter width-input" placeholder="Type your message..."
                    required>
                <input type="hidden" name="receiverid" value="{{ request('id') }}">
                <button type="submit" class="btn btn-primary" style="z-index:0">Send</button>
            </div>
        </form>
        <div id="messages" class="mb-3">
            @foreach($messages as $message)
            @include('partials.message', ['message' => $message])
            @endforeach
        </div>
    </div>
</div>
@endsection
