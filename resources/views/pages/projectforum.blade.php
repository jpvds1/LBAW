@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="col">
        @include('partials.sidebar', ['id' => $project->getId()])
    </div>
    
    <div class="pt-3 d-flex flex-column" style="margin-left: 11%">
        <h2 class="text-primary">{{$project->getName()}}</h2>
        <h3 class="">Forum</h3>
        
        @if(!Auth::user()->getAdmin())
                <label>Add a post:</Label>
                <form action="{{ route('addpost', ['idproject' => $project->getId()]) }}" method="POST">
                    {{ csrf_field() }}
                    <input type="hidden" name="idproject" value="{{$project->getId()}}">
                    <textarea name="content" id="content" class="w-100"></textarea>
                    <div class="d-flex flex-row">
                    <button type="submit" class="button btn-primary button_letter ms-auto">Add</button>
                    </div>
                </form> 
        @endif
        <div class="">
            @foreach ($project->postsOrdered() as $post)
                @include ('partials.post', ['post' => $post])
            @endforeach
        </div>
    </div>
</div>
@endsection