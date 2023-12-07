<div id="task-search">
    <div class="top">
        <h2>All Tasks</h2>
    </div>
    <article class="task_search">
        <form action="/searchtask/{{$project->idproject}}" method="GET">
            <label for="searchQuery">Search:</label>
            <article class="s_t_button">
                <input type="text" id="searchQuery" name="searchtask" placeholder="Enter your search query">

                <button class="search_button" type="submit">Search</button>
            </article>
    </article>

    @if ($tasks->count() > 0)
    @foreach ($tasks as $task)
    <article class="task_border">
        @include('partials.task', ['task' => $task->getTaskFromId(), 'project' => $project])
    </article>
    @endforeach
    @else
    <p>No tasks found.</p>
    @endif
</div>