<div class="container">
    <div class="row">
        <div class="col-md-6 border-end border-2 border-tertiary">
            <a href="/user/{{ $appeal->getUser()->getId() }}" class="bigger_letter">
            {{$appeal->getUser()->getUsername()}}
            </a>
            <p class="pt-4 pb-1">Blocked on: {{$appeal->getDate()}}</p>
            
            <p class="mb-0 bigger_letter" >Reason:</p>
            <p>{{$appeal->getBlock()->getReason()}}</p>
        </div>
        <div class="col-md-6">
        <p">Reason for appeal:</p>
        <p>{{$appeal->getReason()}}</p>
        <form method="POST" action="/deleteappeal">
            @csrf
            @method('DELETE')
            <input type="hidden" name="idappeal" value="{{$appeal->getId()}}">
            <button type="submit" class="btn btn-danger">Delete Appeal</button>
        </form>
    </div>
</div>