<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserController extends Controller
{
    public function showUserProjects()
    {
        if(!Auth::check()) {
            return redirect('/login');
        }
        
        $user = Auth::user();
        
        if($user->admin == TRUE){
            return view('pages.admin');
        }

        $projects = $user->projects;

        return view('pages.projects', compact('projects'));
    }
}
