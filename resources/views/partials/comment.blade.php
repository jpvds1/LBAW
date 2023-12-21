<div class="add_space border-start border-3 border-primary p-4 pt-0 pb-0">
    <p class=>
        <a href="/user/{{ $comment->iduser }}">
            {{$comment->get_user()}}
        </a>
    </p>
    <p class="mt-0">{{$comment->content}}</p>
</div>