@if ($users->count() > 0)
    @foreach ($users as $user)
        @if (!$user->belongsToProject($project) && !$user->blocked && !$user->getAdmin())
            <article class="user_display">
                @include('partials.memberToBeAdded', ['user' => $user, 'project' => $project])
            </article>
        @endif
    @endforeach
@else
    <p>No users found.</p>
@endif
