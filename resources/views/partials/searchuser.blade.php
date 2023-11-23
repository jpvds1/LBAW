@if ($users->count() > 0)
        @foreach ($users as $user)
        
        <article class="user_display">
            @include('partials.user', ['user' => $user])
        </article>
        @endforeach
    @else
        <p>No users found.</p>
@endif