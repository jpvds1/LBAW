<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\View\View;
use App\Models\Project;

class UserController extends Controller
{
    public function showUserProjects(): View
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

    public function showUserProfile(string $id): View
    {
        if(!Auth::check()) {
            return redirect('/login');
        }

        $user = User::findOrFail($id);
        $authuserid = Auth::user()->getId();
        $edit = $user->getId() == $authuserid;
        $admin = Auth::user()->admin; 

        if(Auth::user()->admin or $edit == TRUE){
            return view('pages.userdetails', ['user' => $user, 'admin' => $admin, 'edit' => $edit]);
        } else {
            return view('pages.userprofile', ['user' => $user]);
        }
    }

    public function showUserForm()
    {
        if(!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        
        return view('pages.editprofile', ['user' => $user]);
    }


    public function update(Request $request){
        $user = Auth::user()->getId();
        User::where("iduser", $user)->update([
            "username" => $request->username,
            "name" => $request->name,
            "description" => $request->description
        ]);

        return redirect('user/'.strval($user))->withSuccess('You have successfully registered & logged in!');
    }
}
