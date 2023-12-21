@if ($post->getIdAuthor() == Auth::user()->getId())
<div class="container border border-2 border-tertiary m-4 pt-0 pb-0 ms-auto" style="margin-left: 0%">
    <div class="d-flex flex-row ">
        <h3 class="text-left">{{$post->author()->getName()}}</h3>
        <p class="text-rigth m-5 mt-3 mb-0">{{$post->getDate()}}</p>
    </div>
    <div class="d-flex flex-row justify-content-left">
        <p class="col">{{$post->getContent()}}</p>
    </div>
    <div class="col">
        <form action="{{route('deletepost', ['idproject' => $post->getIdProject(), 'idpost' => $post->getId()])}}"
            method="POST">
            @csrf
            @method('DELETE')
            <div class="d-flex flex-row justify-content-end">
            <button type="submit" class="button btn-primary button_letter">Delete</button>
</div>
        </form>
    </div>
</div>
</div>
@else
<div class="container border border-2 m-4 pt-0 pb-0" style="margin-left: 0%">
    <div class="d-flex flex-row ">
        <h3 class="text-left">{{$post->author()->getName()}}</h3>
        <p class="text-rigth m-5 mt-3 mb-0">{{$post->getDate()}}</p>
    </div>
    <div class="d-flex flex-row justify-content-left">
        <p class="col">{{$post->getContent()}}</p>
    </div>
</div>
@endif