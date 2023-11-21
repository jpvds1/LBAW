<label for="taskname">Task Name</label>
<input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
@if ($errors->has('name'))
    <span class="error">
        {{ $errors->first('name') }}
    </span>
@endif