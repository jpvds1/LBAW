@extends('layouts.app')


@section('content')
<div id="reportUser">
    <form method="POST" action="{{route('reportuser', ['id' => request('id')])}}">
        <label for="Reason">
            <input id="reason" type="text" name="reason" value="{{ old('reason') }}" required autofocus>
            @if ($errors->has('reason'))
            <span class="error">
                {{ $errors->first('name') }}
            </span>
            @endif
            <button type="submit">Submit</button>
    </form>
</div>
@endsection