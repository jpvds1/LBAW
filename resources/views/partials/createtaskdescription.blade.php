<label for="taskdescription">Task Description</label>
<textarea id="description" type="text" name="description" value="{{ old('description') }}" required></textarea>
@if ($errors->has('description'))
    <span class="error">
        {{ $errors->first('description') }}
    </span>
@endif