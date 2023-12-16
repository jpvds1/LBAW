@extends('layouts.app')

@section('content')
<div class="container content-justify-center">
    <h1>Notifications</h1>
    @foreach($notifications as $notification)
        @include('partials.notification', ['notification' => $notification])
    @endforeach
</div>
@endsection