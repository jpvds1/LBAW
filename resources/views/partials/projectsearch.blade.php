<div id="project-search">
    <div class="d-flex flex-column">
        <h2>All Projects</h2>
        <label for="searchQuery">Search:</label>
        <div class="d-flex flex-row">
            <input type="text" id="searchProject" name="searchProject" placeholder="Enter your search query">
            <div class="dropdown">
                <button class="button btn-primary button_letter dropdown-toggle m-3 mt-0 h-80 p-4 pt-0" type="button"
                    id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                    Filter
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                    <li class="dropdown-item">
                        <input type="checkbox" id="favoriteCheckbox" name="filterCheckbox" value="favorite">
                        <label for="favoriteCheckbox">Favorite</label>
                    </li>
                    <li class="dropdown-item">
                        <input type="checkbox" id="archivedCheckbox" name="filterCheckbox" value="archived">
                        <label for="archivedCheckbox">Archived</label>
                    </li>
                    <li class="dropdown-item">
                        <input type="checkbox" id="businessCheckbox" name="filterCheckbox" value="business">
                        <label for="businessCheckbox">Business</label>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <section id="resultSearchProject">
    </section>
</div>