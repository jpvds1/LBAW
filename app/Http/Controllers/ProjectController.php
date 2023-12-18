<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

use App\Models\User;
use App\Models\Project;
use App\Models\Membership;
use App\Models\Favorite;
use App\Models\Logbook;
use App\Models\Notification;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ValidationController;

class ProjectController extends Controller
{
    private $notificationController;

    public function __construct()
    {
        $this->notificationController = new NotificationController();
    }

    public function show(string $id): View
    {
        if(ValidationController::validateUrl(null, $id)){
            return view('pages.invalidurl');
        }

        $project = Project::findOrFail($id);

        $this->authorize('show', $project);

        return view('pages.projectdetails', ['project' => $project]);

    }

    public function showProjectForm(): View
    {
        $this->authorize('showProjectForm', Project::class);
        return view('pages.createproject');
    }

    public function showProjectForum(string $id): View
    {
        if(ValidationController::validateUrl(null, $id)){
            return view('pages.invalidurl');
        }

        $project = Project::findOrFail($id);

        $this->authorize('showProjectForum', $project);

        return view('pages.projectforum', ['project' => $project]);
    }

    public function showProjectLogbook(string $id): View
    {
        if(ValidationController::validateUrl(null, $id)){
            return view('pages.invalidurl');
        }

        $project = Project::findOrFail($id);

        $this->authorize('showProjectLogbook', $project);

        return view('pages.logbook', ['project' => $project]);
    }

    public function showProjectNotMember(Request $request)
    {
        $project = Project::findOrFail($request->idproject);

        $this->authorize('showProjectNotMember', $project);

        if($project->isMember(Auth::user()->getId()))
            return redirect('/project/' . strval($project->getId()));

        return view('pages.projectnotmember', ['project' => $project]);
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

        $logbook = new Logbook();
        $logbook->idproject = $project->getId();
        $logbook->date = date('Y-m-d H:i:s');
        $logbook->idauthor = $userid;
        $logbook->action = 'create project';
        $logbook->description = strval(Auth::user()->getName()) . ' created the project ' . strval($project->getName());
        $logbook->save();

        return redirect('project/' . strval($project->getId()))->withSuccess('You have successfully created a project!');
    }

    public function leaveProject(Request $request)
    {
        $project = Project::findOrFail($request->idproject);
        $this->authorize('leaveProject', $project);

        $membership = Membership::where('iduser', Auth::user()->getId())->where('idproject', $request->idproject)->firstOrFail();
        $membership->delete();

        $logbook = new Logbook();
        $logbook->idproject = $project->getId();
        $logbook->date = date('Y-m-d H:i:s');
        $logbook->idauthor = Auth::user()->getId();
        $logbook->action = 'leave project';
        $logbook->description = strval(Auth::user()->getName()) . ' left the project';
        $logbook->save();

        return redirect('/home')->withSuccess('You have successfully left a project!');
    }

    public function deleteProject(Request $request)
    {
        $project = Project::findOrFail($request->idproject);
        $this->authorize('deleteProject', $project);

        $project->deletethis();
        return redirect('/admin/projects')->withSuccess('You have successfully deleted a project!');
    }

    public function archiveProject(Request $request)
    {
        $project = Project::findOrFail($request->idproject);
        $this->authorize('archiveProject', $project);

        $project->archived = !$project->getArchived();
        $project->save();

        $logbook = new Logbook();
        $logbook->idproject = $project->getId();
        $logbook->date = date('Y-m-d H:i:s');
        $logbook->idauthor = Auth::user()->getId();
        if ($project->getArchived())
        {
            $logbook->action = 'archive';
            $logbook->description = strval(Auth::user()->getName()) . ' archived the project';
        }
        else
        {
            $logbook->action = 'unarchive';
            $logbook->description = strval(Auth::user()->getName()) . ' unarchived the project';
        }
        $logbook->save();
        
        return redirect('/project/'.strval($project->idproject))->withSuccess('You have successfully archived a project!');
    }

    public function showProjectEditForm(Request $request)
    {
        $project = Project::findOrFail($request->idproject);
        $this->authorize('editProject', $project);

        return view('pages.editproject', ['project' => $project]);
    }

    public function editProject(Request $request)
    {
        $project = Project::findOrFail($request->id);
        $this->authorize('editProject', $project);

        $request->validate([
            'name' => 'required|string|max:30',
            'category' => 'required',
            'description' => 'required|string|max:400'
        ]);

        $project->name = $request->name;
        $project->category = $request->category;
        $project->description = $request->description;
        $project->save();

        $logbook = new Logbook();
        $logbook->idproject = $project->getId();
        $logbook->date = date('Y-m-d H:i:s');
        $logbook->idauthor = Auth::user()->getId();
        $logbook->action = 'edit project';
        $logbook->description = strval(Auth::user()->getName()) . ' edited the project details';
        $logbook->save();

        return redirect('/project/'.strval($project->idproject))->withSuccess('You have successfully edited a project!');
    }

    public function showProjectTasks(string $id)
    {
        if (ValidationController::validateUrl(null, $id)){
            return view('pages.invalidurl');
        }

        $project = Project::findOrFail($id);

        $this->authorize('showProjectTasks', $project);

        return view('pages.tasks', ['project' => $project, 'tasks' => $project->tasks]);
    }

    public function showProjectMembers(string $id)
    {
        if (ValidationController::validateUrl(null, $id)){
            return view('pages.invalidurl');
        }

        $project = Project::findOrFail($id);

        $this->authorize('showProjectMembers', $project);

        return view('pages.projectmembers', ['project' => $project]);
    }

    public function inviteMember(Request $request)
    {
        $project = Project::findOrFail($request->idproject);
        $this->authorize('inviteMember', $project);

        $this->notificationController->sendUserProjectNotification($request->iduser, 'invite', $request->idproject);

        
        return redirect('project/' . strval($request->idproject) . '/members')->withSuccess('You have successfully invited a member!');
    }

    public function demoteMember(Request $request)
    {

        $project = Project::findOrFail($request->idproject);

        $this->authorize('demoteMember', $project);

        if ($project->getCoordinators()->count() == 1) {
            return redirect('project/' . strval($request->idproject) . '/members')->withSuccess('You cannot demote the last coordinator!');
        }

        $membership = Membership::where('iduser', $request->iduser)
            ->where('idproject', $request->idproject)
            ->firstOrFail();
        $membership->is_coordinator = false;
        $membership->save();

        $logbook = new Logbook();
        $logbook->idproject = $project->getId();
        $logbook->date = date('Y-m-d H:i:s');
        $logbook->idauthor = Auth::user()->getId();
        $logbook->action = 'demote member';
        $logbook->description = strval(Auth::user()->getName()) . ' demoted ' . User::findOrFail($request->iduser)->getName();
        $logbook->save();

        $this->notificationController->sendUserProjectNotification($request->iduser, 'demoted', $request->idproject);
        foreach($project->users as $user)
        {
            if($user->getId() != $request->iduser && $user->getId() != Auth::user()->getId())
            {
                $this->notificationController->sendUserProjectNotification($user->getId(), 'coordinator change demoted', $request->idproject, $request->iduser);
            }
        }

        return redirect('project/' . strval($request->idproject) . '/members')->withSuccess('You have successfully demoted a member!');
    }


    public function promoteMember(Request $request)
    {
        $project = Project::findOrFail($request->idproject);
        $this->authorize('promoteMember', $project);

        $membership = Membership::where('iduser', $request->iduser)->where('idproject', $request->idproject)->firstOrFail();
        $membership->is_coordinator = true;
        $membership->save();

        $logbook = new Logbook();
        $logbook->idproject = $project->getId();
        $logbook->date = date('Y-m-d H:i:s');
        $logbook->idauthor = Auth::user()->getId();
        $logbook->action = 'promote member';
        $logbook->description = strval(Auth::user()->getName()) . ' promoted ' . User::findOrFail($request->iduser)->getName();
        $logbook->save();

        $this->notificationController->sendUserProjectNotification($request->iduser, 'promoted', $request->idproject);
        foreach($project->users as $user)
        {
            if($user->getId() != $request->iduser && $user->getId() != Auth::user()->getId())
            {
                $this->notificationController->sendUserProjectNotification($user->getId(), 'coordinator change promoted', $request->idproject, $request->iduser);
            }
        }

        return redirect('project/' . strval($request->idproject) . '/members')->withSuccess('You have successfully promoted a member!');
    }

    public function removeMember(Request $request)
    {
        $project = Project::findOrFail($request->idproject);
        $this->authorize('removeMember', $project);

        $membership = Membership::where('iduser', $request->iduser)->where('idproject', $request->idproject)->firstOrFail();
        $membership->delete();

        $logbook = new Logbook();
        $logbook->idproject = $project->getId();
        $logbook->date = date('Y-m-d H:i:s');
        $logbook->idauthor = Auth::user()->getId();
        $logbook->action = 'remove member';
        $logbook->description = strval(Auth::user()->getName()) . ' removed ' . User::findOrFail($request->iduser)->getName();
        $logbook->save();

        return redirect('project/' . strval($request->idproject) . '/members')->withSuccess('You have successfully removed a member!');
    }

    public function searchAddMembers(Request $request)
    {
        $project = Project::findOrFail($request->idproject);

        $members = searchUserReturn($request);

        $membersToBeAdded = $members->filter(function ($user) use ($project) {
            $userProjects = $user->projects;

            return $userProjects->contains(function ($project2) use ($project) {
                return $project2->id === $project->id;
            });
        });


        return view('pages.projectmembers', ['project' => $project, 'membersToBeAdded' => $membersToBeAdded]);
    }

    public function addMember(Request $request)
    {
        $project = Project::findOrFail($request->idproject);
        $user = User::findOrFail($request->iduser);

        Membership::create([
            'iduser' => $user->iduser,
            'idproject' => $project->idproject,
            'is_coordinator' => false
        ]);

        $logbook = new Logbook();
        $logbook->idproject = $project->getId();
        $logbook->date = date('Y-m-d H:i:s');
        $logbook->idauthor = Auth::user()->getId();
        $logbook->action = 'add member';
        $logbook->description = strval(Auth::user()->getName()) . ' added ' . $user->getName();
        $logbook->save();

        $notification = Notification::where('idreceiver', $user->getId())->where('idproject', $project->getId())->where('notification_type', 'invite')->firstOrFail();
        $notification->delete();

        foreach($project->getCoordinators() as $coordinator)
        {
            $this->notificationController->sendUserProjectNotification($coordinator->getIdUser(), 'accepted into project', $project->getId());
        }

        return redirect('project/' . strval($request->idproject) . '/members')->withSuccess('You have successfully added a member!');
    }

    public function favoriteProject(Request $request)
    {
        $project = Project::findOrFail($request->idproject);
        //$this->authorize('favoriteProject', $project);

        $user = Auth::user();
        Favorite::create([
            'iduser' => $user->getId(),
            'idproject' => $project->getId()
        ]);

        return redirect('/home')->withSuccess('You have successfully added a project to your favorites!');
    }

    public function unfavoriteProject(Request $request)
    {
        $project = Project::findOrFail($request->idproject);
        //$this->authorize('unfavoriteProject', $project);

        $user = Auth::user();

        $favorite = Favorite::where('iduser', $user->getId())->where('idproject', $project->getId())->firstOrFail();
        $favorite->delete();

        return redirect('/home')->withSuccess('You have successfully removed a project from your favorites!');
    }
}
