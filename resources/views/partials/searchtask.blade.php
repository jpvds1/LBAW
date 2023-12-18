@if ($tasks->count() > 0)
@foreach ($tasks as $task)
    @include('partials.task', ['task' => $task->getTaskFromId(), 'project' => $project])
@endforeach
@else
<p>No tasks found.</p>
@endif