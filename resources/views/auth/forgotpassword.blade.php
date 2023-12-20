@extends('layouts.app')


@section('content')
<section id="forgotPassword" class="border border-3 border-primary text-left">
<h2 class="text-center mt-2">Forgot Password</h2>

<form method="POST" action="/send" class="text-left p-4 pt-0 pb-0">
    @csrf
    <div class="row">
        <div class="col-md-12">
            <label for="name">Your name</label>
            <input id="name" type="text" name="name" placeholder="Name" required>
            <label for="email">Your email</label>
            <input id="email" type="email" name="email" placeholder="Email" required>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 text-md-end">
            <button class="button btn-primary" type="submit">Send Email</button>
        </div>
    </div>
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif
</form>

</section>
@endsection