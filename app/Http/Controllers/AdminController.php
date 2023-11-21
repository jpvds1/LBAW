<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

use App\Models\User;

class AdminController extends Controller
{
    public function showUserDetails(string $id) : View
    {
        $user = User::findOrFail($id);

        return view('pages.userdetails', ['user' => $user]);
    }
}
