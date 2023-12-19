@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row d-flex justify-content-center">
        <div class="col-md-6">
            <h1 class="text-center">You got blocked</h1>
            <h3 class="text-center">Reason: {{$block->reason}}</h3>
        </div>
    </div>
    <div class="row d-flex justify-content-center">
        <div class="col-md-6">
            @if (Auth::user()->hasAppeal() == TRUE)
                <p class="text-center">You already appealed:</p>
                <p class="text-center">{{Auth::user()->getAppeal()->reason}}</p>
            @else
                <form method="POST" action="{{route('appealblockpost')}}">
                    @method('POST')
                    {{ csrf_field() }}
                    <input id="idblock" type="hidden" name="idblock" value="{{ $block->idblock }}">
                    <label for="reason">Appeal your block</label>
                    <input id="reason" type="text" name="reason" value="{{ old('reason') }}" required>
                    <button type="submit">Submit appeal</button>
                </form>
            @endif
        </div>
    </div>
</div>

@endsection