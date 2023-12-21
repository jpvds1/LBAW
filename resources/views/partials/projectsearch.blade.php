<div id="project-search">
    <div class="d-flex flex-column">
    <div class="d-flex flex-row justify-content-between">
        <h2>All Projects:</h2>
        @if (!Auth::user()->getAdmin())
        <a class="button btn-primary button_letter mr-0" href="/createproject">Create Project</a>
        @endif
    </div>
        <label for="searchQuery">Search:</label>
        <div class="d-flex flex-row">
            <input type="text" id="searchProject" name="searchProject" placeholder="Enter your search query">
            <div class="dropdown">
                <button class="button btn-primary button_letter dropdown-toggle m-3 mt-0 h-80 p-4 pt-0" type="button"
                    id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                    Filter
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                    @if (!Auth::user()->getAdmin())
                    <li class="dropdown-item">
                        <input type="checkbox" id="favorite" name="favorite">
                        <label for="favorite">Favorite</label>
                    </li>
                    <li class="dropdown-item">
                        <input type="checkbox" id="notfavorite" name="notfavorite">
                        <label for="favorite">Not Favorite</label>
                    </li>
                    @else
                    <li class="dropdown-item">
                        <input type="checkbox" id="favorite" name="favorite" style="display:none" disabled>
                        <label for="favorite">Favorite</label>
                    </li>
                    <li class="dropdown-item">
                        <input type="checkbox" id="notfavorite" name="notfavorite" style="display:none" disabled>
                        <label for="favorite" >Not Favorite</label>
                    </li>
                    @endif
                    <li class="dropdown-item">
                        <input type="checkbox" id="archived" name="archived">
                        <label for="archived">Archived</label>
                    </li>
                    <li class="dropdown-item">
                        <input type="checkbox" id="open" name="open">
                        <label for="open">Open</label>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li class="dropdown-item disabled"><p>Categories:</p></li>
                    <li class="dropdown-item">
                        <input type="checkbox" id="business" name="business">
                        <label for="business">Business</label>
                    </li>
                    <li class="dropdown-item">
                        <input type="checkbox" id="productdevelopment" name="productdevelopment">
                        <label for="productdevelopment">Product development</label>
                    </li>
                    <li class="dropdown-item">
                        <input type="checkbox" id="servicedevelopment" name="servicedevelopment">
                        <label for="servicedevelopment">Service development</label>
                    </li>
                    <li class="dropdown-item">
                        <input type="checkbox" id="research" name="research">
                        <label for="research">Research</label>
                    </li>
                    <li class="dropdown-item">
                        <input type="checkbox" id="management" name="management">
                        <label for="management">Management</label>
                    </li>
                    <li class="dropdown-item">
                        <input type="checkbox" id="notdefined" name="notdefined">
                        <label for="notdefined">Not defined</label>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <section id="resultSearchProject">
    </section>
</div>
