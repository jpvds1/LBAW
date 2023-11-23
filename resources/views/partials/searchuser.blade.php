@forelse ($users as $user)
    <article class="search-page-card" id="user{{ $user->id }}">
        <article class="image">
        <h3>Image:</h3>
        </article>
        <a href="../user/{{ $user->iduser }}">{{ $user->name }}</a>
        <h3 class="search-user-card-username">&#64;{{ $user->username }}</h3>
    </article>
@empty
    <h2 class="no_results">
        No results found
    </h2>
@endforelse