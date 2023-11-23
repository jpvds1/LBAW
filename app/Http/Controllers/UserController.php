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

        if(Auth::user()->admin == TRUE or $edit == TRUE){
            return view('pages.userdetails', ['user' => $user, 'edit' => $edit]);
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

    public function blockUser(string $id){
        $user = User::findOrFail($id);
        $user->update([
            "blocked" => TRUE
        ]);

        return redirect('user/'.strval($id))->withSuccess('You have successfully blocked the user!');
    }

    public function unblockUser(string $id){
        $user = User::findOrFail($id);
        $user->update([
            "blocked" => FALSE
        ]);

        return redirect('user/'.strval($id))->withSuccess('You have successfully unblocked the user!');
    }

    private function searchFTS(String $input) {
        $input = empty($input) ? "*" : $input.':*';
        $users = User::select('users.iduser', 'users.name', 'users.username', 'users.email')
                    ->whereRaw("users.tsvectors @@ to_tsquery(?)", [$input])
                    ->where('users.name', '<>', 'deleted')
                    ->orderByRaw("ts_rank(users.tsvectors, to_tsquery(?)) ASC", [$input])
                    ->get();
    
        return view('pages.admin', ['users' => $users, 'projects' => Project::all()]);
    }

    private function searchExact(String $input) {
        
        $users = User::select('users.iduser', 'users.name', 'users.username', 'users.email')
                    ->where('users.username', $input)
                    ->orderBy('users.iduser')
                    ->get();

        return view('pages.admin', ['users' => $users, 'projects' => Project::all()]);
    }

    public function search(Request $request){
        if (!Auth::check()) return null;
        $input = $request->get('search');
        if((strlen($input) > 2) and ($input[0] == '"') and ($input[strlen($input) - 1] == '"')){
            echo "exact match";
            return $this->searchExact(substr($input, 1, strlen($input) - 2));
        }
        return $this->searchFTS($input);
    } 
}
