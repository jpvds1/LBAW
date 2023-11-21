<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Project;

class UserController extends Controller
{
    public function showUserProjects()
    {
        if(!Auth::check()) {
            return redirect('/login');
        }
        
        $user = Auth::user();
        
        if($user->admin == TRUE){

            $allUsers = User::all();
            $allProjects = Project::all();

            return view('pages.admin', ['users' => $allUsers, 'projects' => $allProjects]);
        }

        $projects = $user->projects;

        return view('pages.projects', compact('projects'));
    }
}
