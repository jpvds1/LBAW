<form action="{{ route('createcomment', ['idproject' => $project->idproject, 'idtask' => $task->idtask]) }}" method="POST">
    {{ csrf_field() }}

    <div class="form-group">
        <label for="comment">Comment:</label>
        <textarea name="comment" id="comment" class="form-control" rows="5" required></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>
</form>
