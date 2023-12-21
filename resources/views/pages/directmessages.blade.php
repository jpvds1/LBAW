@extends('layouts.app')

@section('content')
<div class="d-flex flex-row">
    <div class="d-flex flex-column p-4 ms-3 border-end min-height-dm width-dms">
        <div id="messages">
            <h2>DMs</h2>
            @foreach($users as $user)
            <div class="border-bottom border-top pt-2">
                @include('partials.dmuser', ['user' => $user, 'users' => $users])
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection