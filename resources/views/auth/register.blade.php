@extends('layouts.app')

@section('content')
<section id="register">
  <h2>Register</h2>
  <form method="POST" action="{{ route('register') }}">
    {{ csrf_field() }}

    <article class="u_name">
      <label for="username">Username</label>
      <input id="name" type="text" name="username" value="{{ old('username') }}" required autofocus>
      @if ($errors->has('username'))
      <span class="error">
        {{ $errors->first('username') }}
      </span>
      @endif
    </article>


    <article class="email">
      <label for="email">E-Mail Address</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" required>
      @if ($errors->has('email'))
      <span class="error">
        {{ $errors->first('email') }}
      </span>
      @endif
    </article>

    <article class="password">
      <label for="password">Password</label>
      <input id="password" type="password" name="password" required>
      @if ($errors->has('password'))
      <span class="error">
        {{ $errors->first('password') }}
      </span>
      @endif

      <label for="password-confirm">Confirm Password</label>
      <input id="password-confirm" type="password" name="password_confirmation" required>
    </article>


    <article class="birth">
      <label for="date_of_birth">Date of Birth</label>
      <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required>
      @if ($errors->has('date_of_birth'))
      <span class="error">
        {{ $errors->first('date_of_birth') }}
      </span>
      @endif
    </article>


    <article class="buttons">
      <button class="button" type="submit">
        Register
      </button>
      <a class="button" href="{{ route('login') }}">Login</a>
    </article>
  </form>
</section>
@endsection