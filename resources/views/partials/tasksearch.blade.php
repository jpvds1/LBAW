<div id="task-search">
    <div class="top">
        <h2>All Tasks</h2>
    </div>
    <article class="task_search">
        Filters
        <p>assigned</p>
        <p><input type="checkbox" name="assigned" id="assigned">assigned</p>
        <p><input type="checkbox" name="unassigned" id="unassigned">unassigned</p>
        <p>status</p>
        <p><input type="checkbox" name="unfinished" id="unfinished">unfinished</p>
        <p><input type="checkbox" name="finished" id="finished">finished</p>
        <p><input type="checkbox" name="inprogress" id="inprogress">in progress</p>
        <p><input type="checkbox" name="idle" id="idle">idle</p>
        <form action="/searchtask/{{$project->idproject}}" method="GET">
            <article class="s_t_button">
                <label for="searchQuery">Search:</label>
                <input type="text" id="searchTask" name="searchTask" placeholder="Enter your search query">
                <input type="hidden" name="idproject" value="{{ $project->idproject }}">

                <button class="search_button" type="submit">Search</button>
            </article>
    </article>

    <section id="resultSearchTask">
    </section>
</div>