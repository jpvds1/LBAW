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
    <section id="reports">
        <div class="top">
            <h2>All Reports:</h2>
        </div>
        @if ($reports->count() > 0)
        @foreach ($reports as $report)
        <article class="report">
            @include('partials.report', ['report' => $report])
        </article>
        @endforeach
        @else
        <p>No reports found.</p>
        @endif
    </section>
</section>
@endsection