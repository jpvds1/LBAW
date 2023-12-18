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
        <header>
            <div class="container-fluid">
                <div class="row">
                    <div class="col">
                        <h1><a href="{{ url('/home') }}">TeamUp!</a></h1>
                    </div>
                    @if (Auth::check())
                    <div class="col">
                        <a class="button" href="{{ url('/logout') }}"> Logout </a> <span>
                    </div>
                    <div class="col">
                        <a href="/user/{{Auth::user()->getId()}}">{{ Auth::user()->getUsername() }}</a></span>
                    </div>
                    <div class="col">
                        <a class="button" style="margin-top: -5%"
                            href="/user/{{Auth::user()->getId() }}/notifications">notifications</a>
                    </div>
                    <div class="col">
                        <a class="button" style="margin-top: -5%" href="/messages">messages</a>
                    </div>
                    @endif
                </div>
            </div>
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