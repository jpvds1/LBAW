<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;
use App\Models\Project;
use App\Models\Comment;
use App\Models\Assigned;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    
    public function showTask(string $idproject, string $idtask) : View
    {
        $project = Project::findOrFail($idproject);
        $task = Task::findOrFail($idtask);
        $author = User::findOrFail($task->idauthor);

        $this->authorize('showTask', $task);

        return view('pages.taskdetails', ['task' => $task, 'project' => $project, 'author' => $author]);

    }
    

    
    public function showTaskForm(): View
    {
        $this->authorize('showTaskForm', Task::class);
        return view('pages.createtask');
    }

    public function createComment(Request $request)
    {
        $userid = Auth::user()->getId();
        $task = Task::findOrFail($request->idtask);

        $request->validate([
            'content' => 'required|string|max:400',
        ]);

        $this->authorize('createComment', $task);
        Comment::create([
            'iduser' => $userid,
            'idtask' => $request->idtask,
            'content' => $request->comment,
            'date' => date('Y-m-d')
        ]);
        return redirect('project/'.strval($request->idproject).'/task/'.strval($request->idtask))->withSuccess('You have successfully created a comment!');
    }
    
    
    
    public function createTask(Request $request)
    {
        $userid = Auth::user()->getId();

        $request->validate([
            'name' => 'required|string|max:30',
            'description' => 'required|string|max:400',
            'status' => 'required',
            'priority' => 'required'
        ]);

        //$this->authorize('createTask', $request->idproject, Task::class);

        Task::create([
            'idproject' => $request->id,
            'idauthor' => $userid,
            'name' => $request->name,
            'description' => $request->description,
            'date' => date('Y-m-d'),
            'priority' => $request->priority,
            'status' => $request->status
        ]);
        
        return redirect('project/'.strval($request->id).'/tasks')->withSuccess('You have successfully created a task!');   
    }
    
    public function showTaskEditForm(string $idproject, string $idtask) : View
    {

        $project = Project::findOrFail($idproject);
        $task = Task::findOrFail($idtask);
        $author = User::findOrFail($task->idauthor);

        $this->authorize('showTaskEditForm', $task);

        return view('pages.edittask', ['task' => $task, 'project' => $project, 'author' => $author]);
    }

    public function editTask(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:30',
            'description' => 'required|string|max:400',
            'priority' =>'required',
            'status' => 'required'
        ]);
        $task = Task::findOrFail($request->idtask);
        $this->authorize('editTask', $task);
        $task->update([
            'idauthor' => $task->idauthor,
            'name' => $request->name,
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => $request->status
        ]);
        
        return redirect('project/'.strval($request->idproject).'/task/'.strval($request->idtask))->withSuccess('You have successfully edited a task!');   
    }

    public function assignMember(Request $request)
    {
        $task = Task::findOrFail($request->idtask);

        $this->authorize('assignMember', $task);

        $task->assignments()->create([
            'iduser' => $request->iduser,
            'idtask' => $request->idtask
        ]);

        return redirect('project/'.strval($request->idproject).'/task/'.strval($request->idtask))->withSuccess('Member assigned successfully!');
    }

    public function unassignMember(string $idproject, string $idtask, string $iduser)
    {
        $task = Task::findOrFail($idtask);

        $this->authorize('usassignMember', $task);
        $assignment = Assigned::where('iduser', $iduser)
                                ->where('idtask', $idtask)
                                ->first();

        if ($assignment) 
        {
            $assignment->delete();
            return redirect('project/'.strval($idproject).'/task/'.strval($idtask))->withSuccess('Member unassigned successfully!');
        } 
        else 
        {
            return redirect('project/'.strval($idproject).'/task/'.strval($idtask))->withErrors('Member assignment not found!');
        }
    }
}
