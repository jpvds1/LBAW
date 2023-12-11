<div class="container" style="margin-left: 0%">
    <div class="row">
        <h3 class="col">{{$post->author()->getName()}}</h3>
        <p class="col">{{$post->getDate()}}</p>
    </div>
    <div class="row">
        <p class="col">{{$post->getContent()}}</p>
        @if ($post->getIdAuthor() == Auth::user()->getId())
            <div class="col">
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        options
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/home">Edit</a></li>
                        <li>
                            <form class="dropdown-item" action="{{route('deletepost', ['idproject' => $post->getIdProject(), 'idpost' => $post->getId()])}}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        @endif
    </div>
</div>