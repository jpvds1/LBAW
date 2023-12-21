<div class="add_space">
    <form action="{{ route('createcomment', ['idproject' => $project->idproject, 'idtask' => $task->idtask]) }}"
        method="POST" class="w-50">
        {{ csrf_field() }}

        <label for="comment">Comment:</label>
        <textarea name="comment" id="comment" class="form-control fs-4" rows="5" required></textarea>

        <div class="d-flex justify-content-end mt-3">
            <button type="submit" class="button btn-primary button-letter">Submit</button>
        </div>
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
</div>
