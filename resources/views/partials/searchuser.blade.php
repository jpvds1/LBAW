@if ($users->count() > 0)
@foreach ($users as $user)

<article class="user_display h-10 p-2 mt-0">
    @include('partials.user', ['user' => $user])
</article>
@endforeach
@else
<p>No users found.</p>
@endif