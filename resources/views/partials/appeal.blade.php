<div class="container">
    <div class="row">
        <div class="col">
            <a href="/user/{{ $appeal->getUser()->getId() }}">
            <p class="text-dark">{{$appeal->getUser()->getUsername()}}</p>
            </a>
        </div>
        <div class="col">
            <p>{{$appeal->getDate()}}</p>
        </div>
    </div>
    <div class="row">
        <p>Reason for block:</p>
        <p>{{$appeal->getBlock()->getReason()}}</p>
    </div>
    <div class="row">
        <p>Reason for appeal:</p>
        <p>{{$appeal->getReason()}}</p>
    </div>
    <div class="row">
        <form method="POST" action="/deleteappeal">
            @csrf
            @method('DELETE')
            <input type="hidden" name="idappeal" value="{{$appeal->getId()}}">
            <button type="submit" class="btn btn-danger">Delete</button>
        </form>
    </div>
</div>