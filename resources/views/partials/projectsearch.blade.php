<div id="project-search">
    <div class="top">
        <h2>All Projects</h2>
        <div class="col">
            <h3>Filters</h3>
            @if(Auth::user()->getAdmin())
                <input type="checkbox" id="favorite" name="favorite" style="display: none;">
                <input type="checkbox" id="notfavorite" name="notfavorite" style="display: none;">
            @else
                <input type="checkbox" id="favorite" name="favorite">favorite
                <input type="checkbox" id="notfavorite" name="notfavorite">not favorite
            @endif
            <br>Archived
            <input type="checkbox" id="archived" name="archived">archived
            <input type="checkbox" id="open" name="open">open
            <br>--------
            <br>Category
            <input type="checkbox" id="business" name="business">business 
            <input type="checkbox" id="productdevelopment" name="productdevelopment">product development 
            <input type="checkbox" id="servicedevelopment" name="servicedevelopment">service development
            <input type="checkbox" id="research" name="research">research 
            <input type="checkbox" id="management" name="management">management 
            <input type="checkbox" id="notdefined" name="notdefined">not defined 
        </div>
        <label for="searchQuery">Search:</label>
        <input type="text" id="searchProject" name="searchProject" placeholder="Enter your search query">
    </div>

    <section id="resultSearchProject">
    </section>
</div>