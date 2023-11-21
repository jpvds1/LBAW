<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    public function showUserProjects(): View
    {
        if(!Auth::check()) {
            return redirect('/login');
        }
        
        $user = Auth::user();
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

        return view('pages.userprofile', ['user' => $user, 'edit' => $edit]);
    }

    public function showUserForm(string $id)
    {
        if(!Auth::check()) {
            return redirect('/login');
        }

        $user = User::findOrFail($id);
        $authuserid = Auth::user()->getId();
        if($user->getId() == $authuserid) {
            return view('pages.editprofile', ['user' => $user]);
        }
    }
}
