<div class="container" style="margin-left: 0%">
    <div class="row">
        <h3 class="col">{{$post->author()->getName()}}</h3>
        <p class="col">{{$post->getDate()}}</p>
    </div>
    <p class="row">{{$post->getContent()}}</p>
</div>