@extends('layouts.app')

@section('content')
<section id="login" class="border border-3 border-primary text-left">
    <h2 class="text-center mt-2">Login</h2>

    <form method="POST" action="{{ route('login') }}">
        {{ csrf_field() }}
        <article class="text-left p-4 pt-0 pb-0">
            <label for="email">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @if ($errors->has('email'))
            <span class="error">
                {{ $errors->first('email') }}
            </span>
            @endif
        </article>
        <article class="text-left p-4 pt-0 pb-0">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            @if ($errors->has('password'))
            <span class="error">
                {{ $errors->first('password') }}
            </span>
            @endif
        </article>
        <div class="text-center">
        <label class="remember">
            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Remember Me
        </label>
        </div>
        <article class="text-center">
            <button class="button btn-primary w-25" type="submit">
                Login
            </button>
            <a class="button btn-tertiary w-25" href="{{ route('register') }}">Register</a> @if (session('success'))
            <p class="success">
                {{ session('success') }}
            </p>
            @endif
        </article>
    </form>
    <a href="{{ route('google-auth') }}" class="text-decoration-underline text-tertiary d-block text-center mb-2">
        Continue with Google
    </a>
    <a href="{{ route('github-auth') }}" class="text-decoration-underline text-tertiary d-block text-center mb-2">
        Continue with GitHub
    </a>
    </div>
    <a href="{{ route('forgotpassword') }}" class="text-decoration-underline text-primary d-block text-center mb-4 mt-4">
        Forgot Your Password?
    </a>
</section>

@endsection