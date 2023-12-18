@extends('layouts.app')

@section('content')
<section id="create" class="mt-1 border border-3 border-tertiary text-align-left">
  <h2 class="centered_h2 mt-4 mb-0 text-center"> Create a Project:</h2>
  <form method="POST" action="{{ route('createproject') }}" class="d-flex flex-column">
    {{ csrf_field() }}

    <article class="text-left p-5 pb-1">
      <label for="projectname">Project Name:</label>
      <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
      @if ($errors->has('name'))
      <span class="error">
        {{ $errors->first('name') }}
      </span>
      @endif
    </article>
    <article class="text-left p-5 pb-1 pt-1">
      <label for="category">Project Category:</label>
      <select name="category">
        <option value="not defined" default>Not defined</option>
        <option value="business">Business</option>
        <option value="product development">Product Development</option>
        <option value="service development">Service Development</option>
        <option value="research">Research</option>
        <option value="management">Management</option>
      </select>
    </article>

    <article class="text-left p-5 pb-1 pt-1">
      <label for="projectdescription">Project Description</label>
      <textarea id="description" type="text" name="description" value="{{ old('description') }}" required></textarea>
      @if ($errors->has('description'))
      <span class="error">
        {{ $errors->first('description') }}
      </span>
      @endif
    </article>

    <button class="button btn-primary button_letter ms-auto m-5" type="submit">
      Create
    </button>
  </form>
</section>
@endsection