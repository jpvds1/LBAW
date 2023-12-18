@extends('layouts.app')

@section('content')
<section id="login">
    <h2>Login</h2>

    <form method="POST" action="{{ route('login') }}">
        {{ csrf_field() }}
        <article class="email">
            <label for="email">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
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
        </article>
        <label class="remember">
            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Remember Me
        </label>
        <article class="buttons">
            <button class="button" type="submit">
                Login
            </button>
            <a class="button" href="{{ route('register') }}">Register</a> @if (session('success'))
            <p class="success">
                {{ session('success') }}
            </p>
            @endif
        </article>
    </form>

    <a href="{{ route('google-auth') }}">
        <div class="d-flex justify-content-center">
            <button class="btn btn-primary">Continue with Google</button>
        </div>
    </a>

    <a href="{{ route('github-auth') }}">
        <div class="d-flex justify-content-center">
            <button class="btn btn-primary">Continue with GitHub</button>
        </div>
    </a>

    <a href="{{ route('forgotpassword') }}">
        <div class="d-flex justify-content-center">
            <button class="btn btn-primary">Forgot</button>
        </div>
    </a>
</section>

<footer class="navbar fixed-bottom navbar-light border-top" style="background-color: #6699CC;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4 text-center">
                <a href="{{ route('main-features') }}" class="text-decoration-none text-white">
                    <h3>Main Features</h3>
                </a>
            </div>
            <div class="col-md-4 text-center">
                <a href="{{ route('services') }}" class="text-decoration-none text-white">
                    <h3>Services</h3>
                </a>
            </div>
            <div class="col-md-4 text-center">
                <a href="{{ route('about-us') }}" class="text-decoration-none text-white">
                    <h3>About Us</h3>
                </a>
            </div>
        </div>
    </div>
</footer>

@endsection

