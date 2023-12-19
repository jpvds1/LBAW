<div id="user-search">

    <div class="d-flex flex-column">
        <h2>All Users</h2>
        <label for="searchQuery">Search:</label>

        <div class="d-flex flex-row">
            <input type="text" id="searchUser" name="searchUser" placeholder="Enter your search query">
            <div class="dropdown">
                <button class="button btn-primary button_letter dropdown-toggle m-3 mt-0 h-80 p-4 pt-0" type="button"
                    id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                    Filter
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                    <li class="dropdown-item">
                        <input type="checkbox" id="blocked" name="blocked" value="blocked">
                        <label for="blocked">Blocked</label>
                    </li>
                    <li class="dropdown-item">
                        <input type="checkbox" id="unblocked" name="unblocked" value="unblocked">
                        <label for="unblocked">Unblocked</label>
                    </li>
                </ul>
            </div>

        </div>
    </div>

    <section id="resultSearchUser">
    </section>
</div>
