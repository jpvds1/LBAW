@extends('layouts.app')

@section('content')
<div class="container content-justify-center bg-gray min-height-not shadow-lg p-4 h-100">
    <h1 class="text-center">Notifications</h1>
    @foreach($notifications as $notification)
    <div class="m-3">
        @if($notification->getNotificationType() == 'invite')
            @include('partials.notifications.invite', ['notification' => $notification])
        @elseif($notification->getNotificationType() == 'promoted' || $notification->getNotificationType() == 'demoted')
            @include('partials.notifications.promoted', ['notification' => $notification])
        @elseif($notification->getNotificationType() == 'unban')
            @include('partials.notifications.unban', ['notification' => $notification])
        @elseif($notification->getNotificationType() == 'task assigned' || $notification->getNotificationType() == 'task unassigned')
            @include('partials.notifications.assign', ['notification' => $notification])
        @elseif($notification->getNotificationType() == 'task completed' || $notification->getNotificationType() == 'task uncompleted')
            @include('partials.notifications.completedtask', ['notification' => $notification])
        @elseif($notification->getNotificationType() == 'follow' || $notification->getNotificationType() == 'unfollow')
            @include('partials.notifications.follow', ['notification' => $notification])
        @elseif($notification->getNotificationType() == 'direct message')
            @include('partials.notifications.directmessage', ['notification' => $notification])
        @elseif($notification->getNotificationType() == 'accepted into project')
            @include('partials.notifications.joinedproject', ['notification' => $notification])
        @elseif($notification->getNotificationType() == 'coordinator change promoted' || $notification->getNotificationType() == 'coordinator change demoted')
            @include('partials.notifications.coordinatorchange', ['notification' => $notification])
        @endif
    </div>
    @endforeach
</div>
@endsection