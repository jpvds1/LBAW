<div class="user p-2 pt-4 pb-4 border border-2 border-primary">
<a href="/user/{{ $user->getId() }}">
<div class="d-flex align-items-center">
    <div class="w-25">
        <img src="{{ $user->getImage() }}" alt="User Image" class="rounded-circle">
    </div>
    <div class="ml-3 text-start">
        <h3 >{{ $user->username }}</h3>
        <div class="d-inline-block text-dark">
        <p class="m-0">{{$user->name}}</p>
        <p class="m-0">{{ $user->email }}</p>
        @if($user->getBlocked())
            <p class="m-0">Blocked</p>
        @endif
        </div>
    </div>
</div>
</a>
</div>