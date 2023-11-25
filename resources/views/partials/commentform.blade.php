
<form action="{{ route('createcomment', ['idproject' => $project->idproject, 'idtask' => $task->idtask]) }}" method="POST">
    {{ csrf_field() }}

        <label for="comment">Comment:</label>
        <textarea name="comment" id="comment" class="form-control" rows="5" required></textarea>

    <article class= "sub_b">
    <button type="submit" class="btn btn-primary">Submit</button>
    </article>
</form>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif