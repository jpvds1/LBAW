<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function showUserProjects($userId)
    {
        $user = User::findOrFail($userId);
        $projects = $user->projects;

        return view('pages.projects', compact('projects'));
    }
}
