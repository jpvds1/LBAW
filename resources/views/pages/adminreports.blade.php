@extends('layouts.app')

@section('content')
<section id="admin" class="d-flex justify-content-center align-items-start g-2 mt-2">
    <div class="container text-center">
        <div class="col">
            <div class="btn-group mb-5" role="group" aria-label="Basic outlined example">
                <button type="button" class="btn btn-outline-primary"><a href="/admin/projects"
                        class="text-dark">Projects</a></button>
                <button type="button" class="btn btn-outline-primary"><a href="/admin/users"
                        class="text-dark">Users</a></button>
                <button type="button" class="btn btn-outline-primary"><a href="/admin/reports"
                        class="text-dark">Reports</a></button>
                <button type="button" class="btn btn-outline-primary"><a href="/admin/appeals"
                        class="text-dark">Appeals</a></button>
            </div>
        </div>
        <div class="col w-100">
            @include('partials.displayreports', ['reports' => $reports])
        </div>
    </div>
</section>
@endsection