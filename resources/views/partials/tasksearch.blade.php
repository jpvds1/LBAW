<div id="task-search">
        <h3>All Tasks</h3>
    <article class="task_search">
        <form action="/searchtask/{{$project->idproject}}" method="GET">
            <article class="d-flex flex-column">
                <div class="d-flex flex-row">
                    <label for="searchQuery">Search:</label>

                </div>
                <div class="d-flex flex-row">
                    <input type="text" id="searchTask" name="searchTask" placeholder="Enter your search query">
                    <input type="hidden" name="idproject" value="{{ $project->idproject }}">
                    <div class="dropdown justify-content-right">
                        <button class="button btn-primary button_letter dropdown-toggle m-3 mt-0 h-80 p-4 pt-0"
                            type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                            Filter
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                            <li class="dropdown-item">
                                <input type="checkbox" id="assigned" name="assigned">
                                <label for="assigned">Assigned</label>
                            </li>
                            <li class="dropdown-item">
                                <input type="checkbox" id="unassigned" name="unassigned">
                                <label for="unassigned">unassigned</label>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li class="dropdown-item disabled"><p>Status:</p></li>
                            <li class="dropdown-item">
                                <input type="checkbox" id="unfinished" name="unfinished">
                                <label for="unfinished">Unfinished</label>
                            </li>
                            <li class="dropdown-item">
                                <input type="checkbox" id="finished" name="finished">
                                <label for="finished">Finished</label>
                            </li>
                            <li class="dropdown-item">
                                <input type="checkbox" id="inprogress" name="inprogress">
                                <label for="inprogress">In progress</label>
                            </li>
                            <li class="dropdown-item">
                                <input type="checkbox" id="idle" name="idle">
                                <label for="inprogress">Idle</label>
                            </li>
                        </ul>
                    </div>
            </article>
    </article>

    <section id="resultSearchTask">
    </section>
</div>