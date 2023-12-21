@if ($users->count() > 0)
@foreach ($users as $user)
@if (!$user->belongsToProject($project) && !$user->getBlocked() && !$user->getAdmin())
<article class="user_display">
    @include('partials.memberToBeAdded', ['user' => $user, 'project' => $project])
</article>
@endif
@endforeach
@else
<p class="margin-left">No users found.</p>
@endif