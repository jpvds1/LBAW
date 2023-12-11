@extends('layouts.app')

@section('content')
<div class="task-container">
  @include('partials.sidebar', ['id' => request('id')])
  <section id="create_task">
    <h2> Create Task: </h2>
    <form method="POST" action="{{route('createtask', ['id' => request('id')])}}">
      {{ csrf_field() }}

      <article class="create_task_info">
        <article class="c_t_name">
          @include('partials.createtaskname')
        </article>

        <article class="c_t_prio">
          @include('partials.createtaskpriority')
        </article>

        <article class="c_t_stat">
          @include('partials.createtaskstatus')
        </article>

        <article class="c_t_desc">
          @include('partials.createtaskdescription')
        </article>

        <article class="c_t_button">
          <button class="create_button" type="submit">
            Create
          </button>
        </article>
      </article>
    </form>
  </section>
</div>
@endsection