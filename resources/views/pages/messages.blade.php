@extends('layouts.app')

@section('content')
    @foreach($messages as $message)
        @include('partials.message', ['message' => $message])
    @endforeach
    <form method="post" action="{{route('createmessage', ['id' => request('id')])}}">
        @csrf
        <input type="text" name="message" required>
        <input type="hidden" name="receiverid" value="{{request('id')}}">
        <button type="submit">Create</button>
    </form> 
@endsection