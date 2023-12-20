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
        <div class="dropdown">
            <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                options
            </button>
            <ul class="dropdown-menu">
                <li>
                    <form class="dropdown-item"
                        action="{{route('deletepost', ['idproject' => $post->getIdProject(), 'idpost' => $post->getId()])}}"
                        method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </li>
            </ul>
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