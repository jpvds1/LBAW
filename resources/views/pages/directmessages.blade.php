@extends('layouts.app')

@section('content')
    <h2>DMs</h2>
    @foreach($users as $user)
        @include('partials.dmuser', ['user' => $user])
    @endforeach
@endsection