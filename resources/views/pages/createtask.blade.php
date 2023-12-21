@extends('layouts.app')

@section('content')
<div>
  @include('partials.sidebar', ['id' => request('id')])
  <section id="create_task" class="border border-3 border-primary text-left p-5 pt-1">
    <h2 class="text-center"> Create Task: </h2>
    <form method="POST" action="{{route('createtask', ['id' => request('id')])}}">
      {{ csrf_field() }}
          @include('partials.createtaskname')
          @include('partials.createtaskpriority')
          @include('partials.createtaskstatus')
          @include('partials.createtaskdescription')
        <article class="d-flex flex-row">
          <button class="button btn-tertiary button_letter ms-auto" type="submit">
            Create
          </button>
        </article>
      </article>
    </form>
  </section>
</div>
@endsection