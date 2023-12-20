<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <!-- Styles -->
    <link href="{{ url('css/milligram.min.css') }}" rel="stylesheet">
    <link href="{{ url('css/createproject.css') }}" rel="stylesheet">
    <link href="{{ url('css/proj_info.css') }}" rel="stylesheet">
    <link href="{{ url('css/login_reg.css') }}" rel="stylesheet">
    <link href="{{ url('css/profile.css') }}" rel="stylesheet">
    <link href="{{ url('css/random.css') }}" rel="stylesheet">
    <link href="{{ url('css/admin.css') }}" rel="stylesheet">
    <link href="{{ url('css/tasks.css') }}" rel="stylesheet">
    <link href="{{ url('css/team.css') }}" rel="stylesheet">
    <link href="{{ url('css/app.css') }}" rel="stylesheet">
    <script type="text/javascript">
        // Fix for Firefox autofocus CSS bug
        // See: http://stackoverflow.com/questions/18943276/html-5-autofocus-messes-up-css-loading/18945951#18945951
    </script>
    <script type="text/javascript" src={{ url('js/app.js') }} defer>
    </script>
</head>

<body>
    <main>
    <header class="d-flex justify-content-left p-4 gap-5 ">
        <h1><a class="text-white" href="{{ url('/home') }}">TeamUp!</a></h1>

        <div class="btn-group mt-auto ">
            <button type="button" class="text-uppercase btn-tertiary align-items-center remove_padding" data-bs-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                Help<span class="dropdown-toggle m-3"></span>
            </button>
            <span class="visually-hidden">Toggle Dropdown</span>
            <ul class="dropdown-menu">
                <li><a href="{{ route('about-us') }}" class="dropdown-item" href="#">About Us</a></li>
                <li><a href="{{ route('main-features') }}" class="dropdown-item" href="#">Features</a></li>
                <li><a href="{{ route('contact-us') }}" class="dropdown-item" href="#">Contact Us</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a href="{{ route('faq') }}" class="dropdown-item" href="#">FAQ</a></li>
            </ul>
        </div>

        @if (Auth::check())
        <div class="ms-auto me-0 ">
            <span><a class="text-white" href="/user/{{Auth::user()->getId()}}">{{ Auth::user()->getUsername() }}</a></span>
            <a class="button btn-tertiary text-uppercase " href="/user/{{Auth::user()->getId() }}/notifications">notifications</a>
            <a class="button btn-tertiary text-uppercase" href="/messages">messages</a>
            <a class="button btn-tertiary text-uppercase" href="{{ url('/logout') }}"> Logout </a>
        </div>
        @endif
    </header>
        <section id="content">
            @yield('content')
        </section>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>
</body>

</html>