@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="col">
        @include('partials.sidebar', ['id' => $project->getId()])
    </div>
    <div class="col" style="margin-left: 11%">
        <h1 class="row">{{$project->getName()}}</h1>
        <h2 class="row">Forum</h2>
        <div class="row">
            @foreach ($project->postsOrdered() as $post)
                @include ('partials.post', ['post' => $post])
            @endforeach
        </div>
        <div class="row">
            <form action="{{ route('addpost', ['idproject' => $project->getId()]) }}" method="POST">
                {{ csrf_field() }}
                <input type="hidden" name="idproject" value="{{$project->getId()}}">
                <textarea name="content" id="content" cols="30" rows="10" class="col"></textarea>
                <button type="submit" class="col">Add</button>
            </form>
        </div>
    </div>
</div>
@endsection