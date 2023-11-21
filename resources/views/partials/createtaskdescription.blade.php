<label for="taskdescription">Task Description</label>
<input id="description" type="text" name="description" value="{{ old('description') }}" required>
@if ($errors->has('description'))
    <span class="error">
        {{ $errors->first('description') }}
    </span>
@endif