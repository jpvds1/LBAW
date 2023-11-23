<div class="comment">
    <p>
        <a href = "/user/{{ $comment->iduser }}">
            {{$comment->get_user()}}
        </a>
    </p>
    <p>{{$comment->content}}</p>
</div>