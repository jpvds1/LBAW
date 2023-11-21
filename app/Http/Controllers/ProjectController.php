<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

use App\Models\User;
use App\Models\Project;

class ProjectController extends Controller
{

    public function showProjectForm(): View
    {
        return view('pages.createproject');
    }
    
    public function createProject(Request $request)
    {
        $userid = Auth::user()->iduser;


        $idproject = Project::create([
            'name' => $request->name,
            'archived' => FALSE,
            'category' => $request->category,
            'description' => $request->description,
            'date_of_creation' => date('Y-m-d'),
            'idauthor' => $userid
        ]);
            
        return redirect()->route('project/{{$idproject}}')->withSuccess('You have successfully created a project!');
    }
}
