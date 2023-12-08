@extends('layouts.app')

@section('content')
<section id="admin">

    <ul class="nav justify-content-center top">
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="/admin/projects">Projects</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/admin/users">Users</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/admin/reports">Reports</a>
        </li>
    </ul>

    @include('partials.projectsearch', ['projects' => $projects])

</section>
@endsection