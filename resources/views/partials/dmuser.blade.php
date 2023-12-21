<div class="dmuser">
    <a href="{{route('messages', ['id' => $user->getId(), 'users' => $users])}}" class="text-dark"><h3>{{ $user->getUsername() }}</h3></a>
    <p>{{$user->getDescription()}}</p>
</div>