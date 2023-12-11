@if ($tasks->count() > 0)
@foreach ($tasks as $task)
<article class="task_border">
    @include('partials.task', ['task' => $task->getTaskFromId(), 'project' => $project])
</article>
@endforeach
@else
<p>No tasks found.</p>
@endif