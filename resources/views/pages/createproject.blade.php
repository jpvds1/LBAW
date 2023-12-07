@extends('layouts.app')

@section('content')
<section id="create">
  <h2> Create a Project:</h2>
  <form method="POST" action="{{ route('createproject') }}">
    {{ csrf_field() }}

    <article class="proj_name">
      <label for="projectname">Project Name:</label>
      <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
      @if ($errors->has('name'))
      <span class="error">
        {{ $errors->first('name') }}
      </span>
      @endif
    </article>
    <article class="proj_cat">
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

    <article class="proj_desc">
      <label for="projectdescription">Project Description</label>
      <textarea id="description" type="text" name="description" value="{{ old('description') }}" required></textarea>
      @if ($errors->has('description'))
      <span class="error">
        {{ $errors->first('description') }}
      </span>
      @endif
    </article>

    <button class="sub_create" type="submit">
      Create
    </button>
  </form>
</section>
@endsection