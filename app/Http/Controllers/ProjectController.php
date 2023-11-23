<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

use App\Models\User;
use App\Models\Project;
use App\Models\Membership;

class ProjectController extends Controller
{
    public function show(string $id) : View
    {
        $project = Project::findOrFail($id);

        $this->authorize('show', $project);

        return view('pages.projectdetails', ['project' => $project]);

    }

    public function showProjectForm(): View
    {
        $this->authorize('showProjectForm', Project::class);
        return view('pages.createproject');
    }
    
    public function createProject(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:30',
            'category' => 'required',
            'description' => 'required|string|max:400'
        ]);

        $this->authorize('createProject', Project::class);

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

    public function showProjectTasks(string $id)
    {   
        $project = Project::findOrFail($id);

        $this->authorize('showProjectTasks', $project);

        return view('pages.tasks', ['project' => $project, 'tasks' => $project->tasks]);
    }

    public function showProjectMembers(string $id)
    {
        $project = Project::findOrFail($id);

        $this->authorize('showProjectMembers', $project);

        return view('pages.projectmembers', ['project' => $project]);
    }

    public function demoteMember(Request $request)
    {
        $project = Project::findOrFail($request->idproject);
        $this->authorize('demoteMember', $project);
        $membership = Membership::where('iduser', $request->iduser)->where('idproject', $request->idproject)->firstOrFail();
        $membership->is_coordinator = false;
        $membership->save();

        return redirect('project/'.strval($request->idproject).'/members')->withSuccess('You have successfully demoted a member!');
    }

    public function promoteMember(Request $request)
    {
        $project = Project::findOrFail($request->idproject);
        $this->authorize('promoteMember', $project);

        $membership = Membership::where('iduser', $request->iduser)->where('idproject', $request->idproject)->firstOrFail();
        $membership->is_coordinator = true;
        $membership->save();

        return redirect('project/'.strval($request->idproject).'/members')->withSuccess('You have successfully promoted a member!');
    }

    public function removeMember(Request $request)
    {
        $project = Project::findOrFail($request->idproject);
        $this->authorize('removeMember', $project);

        $membership = Membership::where('iduser', $request->iduser)->where('idproject', $request->idproject)->firstOrFail();
        $membership->delete();

        return redirect('project/'.strval($request->idproject).'/members')->withSuccess('You have successfully removed a member!');
    }
}
