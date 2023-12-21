@extends('layouts.app')

@section('title', $user->getUsername())
@section('content')
<div class="container">
  <div class="row">
    <section id="editprofile" class=" col-md-10 border border-2 border-primary text-left mx-auto mt-2">
      <h2 class="text-center mt-2 mb-0">Edit Profile</h2>
      <form method="POST" action="{{ route('editprofile')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <article class="p-4 pt-0 pb-0">

          <article class="editinput">
            <label for="username">Username</label>
            <input id="username" type="text" name="username" value="{{ $user->getUsername() }}" required autofocus>
            @if ($errors->has('username'))
            <span class="error">
              {{ $errors->first('username') }}
            </span>
            @endif
          </article>

          <article class="editinput">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ $user->getName() }}">
            @if ($errors->has('email'))
            <span class="error">
              {{ $errors->first('email') }}
            </span>
            @endif
          </article>

          <article class="editinput">
            <label for="description">Description</label>
            <textarea id="description" type="text" name="description">{{ $user->getDescription() }}</textarea>
            @if ($errors->has('email'))
            <span class="error">
              {{ $errors->first('email') }}
            </span>
            @endif
          </article>

          <input name="file" type="file">
          <input name="id" type="number" value="{{ $user->id }}" hidden>
          <input name="type" type="text" value="profile" hidden>


          <article class="editbuttons">
            <button class="button btn-primary ms-auto button_letter" type="submit">
              Edit
            </button>
          </article>
        </article>
      </form>
    </section>
  </div>
</div>

@endsection