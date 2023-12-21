@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <div id="messages">
                <h2>DMs</h2>
                @foreach($users as $user)
                @include('partials.dmuser', ['user' => $user, 'users' => $users])
                @endforeach
            </div>
        </div>
        <div class="col">
            <p>Select a message thread</p>
        </div>
    </div>
</div>
@endsection