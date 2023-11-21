<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;
use App\Models\Project;
use Illuminate\View\View;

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
    

    /*
    public function showProjectForm(): View
    {
        return view('pages.createproject');
    }
    */
    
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
