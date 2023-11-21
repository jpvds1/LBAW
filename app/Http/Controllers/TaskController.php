<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;
use App\Models\Project;
use App\Models\Comment;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    
    public function showTask(string $idproject, string $idtask) : View
    {
        $project = Project::findOrFail($idproject);
        $task = Task::findOrFail($idtask);
        $author = User::findOrFail($task->idauthor);

        //$this->authorize('show', $project);

        return view('pages.taskdetails', ['task' => $task, 'project' => $project, 'author' => $author]);

    }
    

    
    public function showTaskForm(): View
    {
        return view('pages.createtask');
    }

    public function createComment(Request $request)
    {
        $userid = Auth::user()->getId();
        Comment::create([
            'iduser' => $userid,
            'idtask' => $request->idtask,
            'content' => $request->comment,
            'date' => date('Y-m-d')
        ]);
        return redirect('project/'.strval($request->idproject).'/task/'.strval($request->idtask))->withSuccess('You have successfully created a comment!');
    }
    
    
    /*
    public function createProject(Request $request)
    {
        $userid = Auth::user()->getId();


        $project = Project::create([
            'name' => $request->name,
            'archived' => FALSE,
            'category' => $request->category,
            'description' => $request->description,
            'date_of_creation' => date('Y-m-d'),
            'idauthor' => $userid
        ]);
            
        return redirect('project/'.strval($project->getId()))->withSuccess('You have successfully created a project!');
    }
    */
}
