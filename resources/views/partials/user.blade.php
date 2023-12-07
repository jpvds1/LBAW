<div class="user">
    <a href="/user/{{ $user->getId() }}">
        <h3>{{ $user->username }}</h3>
        <p>{{$user->name}}</p>
        <p>{{ $user->email }}</p>
        @if($user->getBlocked())
        <p>Blocked</p>
        @endif
    </a>
</div>