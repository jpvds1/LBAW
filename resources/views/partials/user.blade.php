<div class="user">
<a href = "/user/{{ $user->getId() }}">
    <h3>{{ $user->getUsername() }}</h3>
    <p>{{$user->getName()}}</p>
    <p>{{ $user->getEmail() }}</p>
</a>
</div>