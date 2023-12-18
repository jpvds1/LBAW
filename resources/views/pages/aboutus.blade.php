@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="text-center mb-4">About Us</h1>
        <div class="row justify-content-center">
            <div class="col-md-3 mb-4">
                <div class="card">
                    <img src="{{ asset('images/image.jpg') }}" class="card-img-top" alt="Member 1">
                    <div class="card-body text-center">
                        <h5 class="card-title">Nome Sujeito</h5>
                        <p class="card-text">email@example.com</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <img src="{{ asset('images/image.jpg') }}" class="card-img-top" alt="Member 2">
                    <div class="card-body text-center">
                        <h5 class="card-title">Nome Sujeito</h5>
                        <p class="card-text">email@example.com</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <img src="{{ asset('images/image.jpg') }}" class="card-img-top" alt="Member 2">
                    <div class="card-body text-center">
                        <h5 class="card-title">Nome Sujeito</h5>
                        <p class="card-text">email@example.com</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <img src="{{ asset('images/image.jpg') }}" class="card-img-top" alt="Member 2">
                    <div class="card-body text-center">
                        <h5 class="card-title">Nome Sujeito</h5>
                        <p class="card-text">email@example.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
