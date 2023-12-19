<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\View\View;
use App\Models\Project;
use App\Models\Task;
use App\Models\Report;
use App\Models\Block;
use App\Models\Appeal;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\FileController;
use App\Models\Notification;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ValidationController;

class UserController extends Controller
{
    private $notificationController;

    public function __construct()
    {
        $this->notificationController = new NotificationController();
    }
    public function showUserProjects()
    {
        if(!Auth::check())
        {
            return redirect()->route('login');
        }
        $this->authorize('showUserProjects', User::class);

        $user = Auth::user();

        if ($user->admin == TRUE) {

            $allUsers = User::all();
            $allProjects = Project::all();

            return redirect('/admin/projects');
        }

        if ($user->getBlocked() == TRUE)
        {
            return redirect()->route('appealblockget');
        }

        if($user->blocked == TRUE){
            return view('pages.blocked');
        }

        $projects = $user->projects;

        return view('pages.projects', compact('projects'));
    }

    public function showAdminProjects()
    {
        $this->authorize('showAdminProjects', User::class);

        $allProjects = Project::all();

        return view('pages.adminprojects', ['projects' => $allProjects]);
    }

    public function showAdminUsers()
    {
        $this->authorize('showAdminUsers', User::class);

        $allUsers = User::all();

        return view('pages.adminusers', ['users' => $allUsers]);
    }

    public function showAdminReports()
    {
        $this->authorize('showAdminReports', User::class);

        $allReports = Report::all();

        return view('pages.adminreports', ['reports' => $allReports]);
    }

    public function showAdminAppeals()
    {
        $this->authorize('showAdminAppeals', User::class);

        $allAppeals = Appeal::all();

        return view('pages.adminappeals', ['appeals' => $allAppeals]);
    }

    public function showAppealBlockPage()
    {
        $user = Auth::user();
        $this->authorize('showAppealBlockPage', $user);
        $block = Block::where('iduser', $user->getId())->first();
        return view('pages.appealblockpage', ['block' => $block]);
    }

    public function appealBlock(Request $request)
    {
        $this->authorize('appealBlock', User::class);
        $request->validate([
            'reason' => 'required|string|max:400'
        ]);
        $appeal = new Appeal();
        $appeal->reason = $request->reason;
        $appeal->date = date("Y-m-d");
        $appeal->iduser = Auth::user()->getId();
        $appeal->save();
        return redirect()->route('appealblockget')->withSuccess('You have successfully appealed your block!');
    }

    public function deleteAppeal(Request $request)
    {
        $this->authorize('deleteAppeal', User::class);
        $appeal = Appeal::findOrFail($request->idappeal);
        $appeal->delete();
        return redirect('admin/appeals')->withSuccess('You have successfully deleted the appeal!');
    }

    public function showUserProfile(string $id): View
    {
        $this->authorize('showUserProfile', User::class);
    
        if (ValidationController::validateUrl($id)){
            return view('pages.invalidurl');
        }

        $user = User::findOrFail($id);
        $authuserid = Auth::user()->getId();
        $edit = $user->getId() == $authuserid;

        if (Auth::user()->admin == TRUE or $edit == TRUE) {
            return view('pages.userdetails', ['user' => $user, 'edit' => $edit]);
        } else {
            return view('pages.userprofile', ['user' => $user]);
        }
    }

    public function showUserForm()
    {
        $this->authorize('showUserForm', User::class);

        $user = Auth::user();

        return view('pages.editprofile', ['user' => $user]);
    }


    public function update(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:30',
            'name' => 'string|max:30',
            'description' => 'string|max:400'
        ]);
        $user = Auth::user()->getId();
        $image = Auth::user()->image;
        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $image = FileController::upload($request);
            FileController::delete('profile/'.Auth::user()->image);
        }
        
        User::where("iduser", $user)->update([
            "username" => $request->username,
            "name" => $request->name,
            "description" => $request->description,
            "image" => $image
        ]);

        return redirect('user/' . strval($user))->withSuccess('You have successfully registered & logged in!');
    }

    public function deleteProfile()
    {
        $user = Auth::user();
        $this->authorize('deleteProfile', $user);
        $user->update([
            "deleted" => TRUE,
            "username" => "deleted" . $user->getId(),
            "name" => "deleted",
            "email" => "deleted" . $user->getId(),
            "password" => "deleted",
            "description" => "deleted",
            "date_of_entry" => "1900-01-01",
            "date_of_birth" => "1900-01-01",
            "blocked" => FALSE,
            "admin" => FALSE
        ]);

        Auth::logout();

        return redirect('/login')->withSuccess('You have successfully deleted your profile!');
    }

    public function blockUser(Request $request)
    {
        $this->authorize('blockUser', User::class);

        $request->validate([
            'reason' => 'required|string|max:400'
        ]);

        $block = new Block();
        $block->iduser = $request->iduser;
        $block->date = date("Y-m-d");
        $block->reason = $request->reason;
        $block->save();

        return redirect('user/' . strval($request->iduser))->withSuccess('You have successfully blocked the user!');
    }

    public function unblockUser(Request $request)
    {
        $this->authorize('unblockUser', User::class);

        $block = Block::where('iduser', $request->iduser)->first();
        $block->delete();

        $this->notificationController->sendUserNotification($request->iduser, 'unban');

        return redirect('user/' . strval($request->iduser))->withSuccess('You have successfully unblocked the user!');
    }

    // Search User
    private function searchFtsUser(string $input)
    {
        $input = empty($input) ? "*" : $input . ':*';
        $length = strlen($input);

        for ($i = 0; $i < $length; $i++) {
            if ($input[$i] == ' ') {
                $input[$i] = '&';
            }
        }

        $users = User::select("*")
            ->whereRaw("users.tsvectors @@ to_tsquery(?)", [$input])
            ->where('users.name', '<>', 'deleted')
            ->orderByRaw("ts_rank(users.tsvectors, to_tsquery(?)) ASC", [$input])
            ->get();

        return $users;
    }

    private function searchExactUser(string $input)
    {

        $users = User::select("*")
            ->where('users.username', $input)
            ->orderBy('users.iduser')
            ->get();

        return $users;
    }

    public function searchUser(Request $request)
    {
        if (!Auth::check())
            return null;
        $input = $request->get('searchUser');

        $users = [];
        $filteredusers = collect();
        if($request->filters)
        {
            $filters = json_decode($request->get('filters'), true);
        }
        else
        {
            $filters = ['blocked' => true, 'unblocked' => true];
        }
        
        log::info($filters);

        if (($input == NULL) && ($filteredusers->isEmpty())) {
            $users = User::all();
        }
        elseif ((strlen($input) > 2) and ($input[0] == '"') and ($input[strlen($input) - 1] == '"')) {
            $users = $this->searchExactUser(substr($input, 1, strlen($input) - 2));
        }
        else
        {
            $users = $this->searchFtsUser($input);
        }

        foreach($users as $user)
        {
            if(($filters['blocked'] && $user->getBLocked()) || ($filters['unblocked'] && !$user->getBlocked()) || (!$filters['blocked'] && !$filters['unblocked']))
            {
                $filteredusers->push($user);
            }
        }

        return view('partials.searchuser', ['users' => $filteredusers])->render();
    }

    // Search Member
    private function searchFtsMember(string $input, Project $project)
    {
        $input = empty($input) ? "*" : $input . ':*';
        $length = strlen($input);

        for ($i = 0; $i < $length; $i++) {
            if ($input[$i] == ' ') {
                $input[$i] = '&';
            }
        }

        $users = User::select('*')
            ->whereRaw("users.tsvectors @@ to_tsquery(?)", [$input])
            ->where('users.name', '<>', 'deleted')
            ->orderByRaw("ts_rank(users.tsvectors, to_tsquery(?)) ASC", [$input])
            ->get();

        return $users;
    }

    private function searchExactMember(string $input, Project $project)
    {
        $users = User::select('*')
            ->where(function ($query) use ($input) {
                $query->where('users.username', $input)
                    ->orWhere('users.name', $input);
            })
            ->orderBy('users.iduser')
            ->get();


        return $users;
    }

    public function searchMember(Request $request)
    {
        $users = array();
        $input = $request->get('searchMember');
        $project = Project::findOrFail($request->idproject);
        if ($input == NULL) {
            return "";
        }
        if ((strlen($input) > 2) and ($input[0] == '"') and ($input[strlen($input) - 1] == '"')) {
            $users = $this->searchExactMember(substr($input, 1, strlen($input) - 2), $project);
        }
        else
        {
            $users = $this->searchFtsMember($input, $project);
        }
        return view('partials.searchmember', ['users' => $users, 'project' => $project])->render();
    }

    // Search Projects
    private function searchFtsProject(string $input)
    {
        $input = empty($input) ? "*" : $input . ':*';
        $length = strlen($input);

        for ($i = 0; $i < $length; $i++) {
            if ($input[$i] == ' ') {
                $input[$i] = '&';
            }
        }

        $projects = Project::select('projects.idproject', 'projects.name', 'projects.description', 'projects.category')
            ->whereRaw("projects.tsvectors @@ to_tsquery(?)", [$input])
            ->where('projects.name', '<>', 'deleted')
            ->orderByRaw("ts_rank(projects.tsvectors, to_tsquery(?)) ASC", [$input])
            ->get();

        return $projects;
    }

    private function searchExactProject(string $input)
    {

        $projects = Project::select('projects.idproject', 'projects.name', 'projects.description', 'projects.category')
            ->where('projects.name', $input)
            ->orderBy('projects.idproject')
            ->get();

        return $projects;
    }

    public function searchProject(Request $request)
    {
        if (!Auth::check())
            return null;
        $input = $request->get('searchProject');

        $projects = [];
        $filteredprojects = collect();
        if($request->filters)
        {
            $filters = json_decode($request->get('filters'), true);
        }
        else
        {
            $filters = [
                'archived' => true, 
                'open' => true,
                'business' => true,
                'product development' => true,
                'service development' => true,
                'research' => true,
                'management' => true,
                'not defined' => true,
                'favorite' => true,
                'not favorite' => true
            ];
        }

        if ($input == NULL) {
            $projects = Project::all();
        }
        elseif ((strlen($input) > 2) and ($input[0] == '"') and ($input[strlen($input) - 1] == '"')) {
            $projects = $this->searchExactProject(substr($input, 1, strlen($input) - 2));
        }
        else
        {
            $projects = $this->searchFtsProject($input);
        }

        foreach($projects as $project)
        {
            if(($filters['archived'] && $project->getArchived()) || ($filters['open'] && !$project->getArchived()) || (!$filters['open'] && !$filters['archived']))
            {
                if($filters[$project->getCategory()] || (!$filters['business'] && !$filters['product development'] && !$filters['service development'] && !$filters['research'] && !$filters['management'] && !$filters['not defined']))
                {
                    if(auth()->user()->getAdmin())
                    {
                        $filteredprojects->push($project);
                    }
                    else
                    {
                        if($project->isMember(auth()->user()->getId()))
                        {
                            if(($filters['favorite'] && $project->isFavorite(Auth::user()->getId())) || ($filters['not favorite'] && !$project->isFavorite(Auth::user()->getId())) || (!$filters['favorite'] && !$filters['not favorite']))
                            {
                                $filteredprojects->push($project);
                            }
                        }
                    }
                }
            }
        }
        

        return view('partials.searchproject', ['projects' => $filteredprojects])->render();
    }

    // Search Tasks
    private function searchFtsTask(string $input, Project $project)
    {
        $input = empty($input) ? "*" : $input . ':*';
        $length = strlen($input);

        for ($i = 0; $i < $length; $i++) {
            if ($input[$i] == ' ') {
                $input[$i] = '&';
            }
        }

        $tasks = Task::select('*')
            ->whereRaw("tasks.tsvectors @@ to_tsquery(?)", [$input])
            ->where('tasks.idproject', $project->getId())
            ->orderByRaw("ts_rank(tasks.tsvectors, to_tsquery(?)) ASC", [$input])
            ->get();

        return $tasks;
    }

    private function searchExactTask(string $input, Project $project)
    {
        $tasks = Task::select('*')
            ->where('tasks.name', $input)
            ->where('tasks.idproject', $project->getId())
            ->orderBy('tasks.idtask')
            ->get();

        return $tasks;
    }

    public function searchTask(Request $request)
    {
        if (!Auth::check())
            return null;
        $project = Project::findOrFail($request->idproject);
        $input = $request->get('searchTask');

        $tasks = [];
        $filteredtasks = collect();
        if($request->filters)
        {
            $filters = json_decode($request->get('filters'), true);
        }
        else
        {
            $filters = [
                'assigned' => true, 
                'unassigned' => true,
                'unfinished' => true,
                'finished' => true,
                'in progress' => true,
                'idle' => true
            ];
        }

        if ($input == NULL) {
            $tasks = Task::all()->where('idproject', $project->getId());
        }
        elseif ((strlen($input) > 2) and ($input[0] == '"') and ($input[strlen($input) - 1] == '"')) {
            $tasks = $this->searchExactTask(substr($input, 1, strlen($input) - 2), $project);
        }
        else
        {
            $tasks = $this->searchFtsTask($input, $project);
        }

        foreach($tasks as $task)
        {
            if(($filters['assigned'] && $task->isUserAssigned(Auth::user()->getId())) || ($filters['unassigned'] && !$task->isUserAssigned(Auth::user()->getId())) || (!$filters['assigned'] && !$filters['unassigned']))
            {
                if($filters[$task->getStatus()]  || (!$filters['finished'] && !$filters['unfinished'] && !$filters['idle'] && !$filters['in progress']))
                {
                    $filteredtasks->push($task);
                }
            }
        }

        return view('partials.searchtask', ['tasks' => $filteredtasks, 'project' => $project])->render();
    }

    public function getAPIUser(string $id){
        $user = User::findOrFail($id);
        return response()->json(['user' => $user]);
    }
}