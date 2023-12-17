@extends('layouts.app')

@section('content')
<div class="container content-justify-center">
    <h1>Notifications</h1>
    @foreach($notifications as $notification)
        @if($notification->getNotificationType() == 'invite')
            @include('partials.notifications.invite', ['notification' => $notification])
        @else
            @include('partials.notification', ['notification' => $notification])
        @endif
    @endforeach
</div>
@endsection