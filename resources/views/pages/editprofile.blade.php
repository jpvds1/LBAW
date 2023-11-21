@extends('layouts.app')

@section('title', $user->username)

@section('content')
<form method="POST" action="{{ route('editprofile/{{$user->getId()}}')}}">
    {{ csrf_field() }}

    <label for="username">Username</label>
    <input id="username" type="text" name="username" value="{{ $user->username }}" required autofocus>
    @if ($errors->has('username'))
      <span class="error">
          {{ $errors->first('username') }}
      </span>
    @endif

    <label for="name">Name</label>
    <input id="name" type="text" name="email" value="{{ $user->name }}" required>
    @if ($errors->has('email'))
      <span class="error">
          {{ $errors->first('email') }}
      </span>
    @endif

    <label for="description">Description</label>
    <input id="description" type="text" name="description" value="{{ $user->description }}" required>
    @if ($errors->has('email'))
      <span class="error">
          {{ $errors->first('email') }}
      </span>
    @endif

    <button type="submit">
      Edit
    </button>
</form>
@endsection


