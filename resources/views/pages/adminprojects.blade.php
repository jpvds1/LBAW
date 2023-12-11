@extends('layouts.app')

@section('content')
<section id="admin" class="d-flex justify-content-center">
    <div class="container text-center">
        <div class="col">
            <ul class="nav justify-content-center">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="/admin/projects">Projects</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/users">Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/reports">Reports</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/appeals">Appeals</a>
                </li>
            </ul>
        </div>
        <div class="col">
            @include('partials.projectsearch', ['projects' => $projects])
        </div>
    </div>
</section>
@endsection