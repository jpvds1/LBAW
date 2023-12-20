<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Project;
use App\Models\Membership;
use App\Models\Notification;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ProjectPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function show(User $user, Project $project)
    {
        return Auth::check() && ((Membership::where('idproject', $project->getId())->where('iduser', $user->getId())->exists() && !$user->getBlocked()) || $user->getAdmin());
    }

    public function showProjectForm(User $user)
    {
        return Auth::check() && !$user->getBlocked();
    }

    public function createProject(User $user)
    {
        return Auth::check() && !$user->admin && !$user->getBlocked();
    }

    public function showProjectTasks(User $user, Project $project)
    {
        return Auth::check() && ((Membership::where('idproject', $project->getId())->where('iduser', $user->getId())->exists() && !$user->getBlocked()) || $user->getAdmin());
    }

    public function showProjectMembers(User $user, Project $project)
    {
        return Auth::check() && ((Membership::where('idproject', $project->getId())->where('iduser', $user->getId())->exists() && !$user->getBlocked()) || $user->getAdmin());
    }

    public function demoteMember(User $user, Project $project)
    {
        $coordinator = Membership::where('idproject', $project->getId())->where('iduser', $user->getId())->where('is_coordinator', true);
        return Auth::check() && $coordinator && !$user->getBlocked();
    }

    public function promoteMember(User $user, Project $project)
    {
        $coordinator = Membership::where('idproject', $project->getId())->where('iduser', $user->getId())->where('is_coordinator', true);
        return Auth::check() && $coordinator && !$user->getBlocked();
    }

    public function removeMember(User $user, Project $project)
    {
        $coordinator = Membership::where('idproject', $project->getId())->where('iduser', $user->getId())->where('is_coordinator', true);
        return Auth::check() && $coordinator && !$user->getBlocked();
    }

    public function leaveProject(User $user, Project $project)
    {
        return Auth::check() && !$user->getBlocked() && Membership::where('idproject', $project->getId())->where('iduser', $user->getId())->exists();
    }

    public function deleteProject(User $user, Project $project)
    {
        return Auth::check() && $user->getAdmin();
    }

    public function archiveProject(User $user, Project $project)
    {
        return Auth::check() && $project->isCoordinator($user->getId()) && !$user->getBlocked();
    }
    
    public function editProject(User $user, Project $project)
    {
        return Auth::check() && $project->isCoordinator($user->getId()) && !$user->getBlocked();
    }

    public function showProjectLogbook(User $user, Project $project)
    {
        return Auth::check() && (($project->isCoordinator($user->getId()) && !$user->getBlocked()) || $user->getAdmin());
    }

    public function showProjectForum(User $user, Project $project)
    {
        return Auth::check() && ((Membership::where('idproject', $project->getId())->where('iduser', $user->getId())->exists() && !$user->getBlocked()) || $user->getAdmin());
    }

    public function showProjectChecklist(User $user, Project $project)
    {
        return Auth::check() && Membership::where('idproject', $project->getId())->where('iduser', $user->getId())->exists() && !$user->getBlocked();
    }

    public function inviteMember(User $user, Project $project)
    {
        return Auth::check() && $project->isCoordinator($user->getId()) && !$user->getBlocked();
    }

    public function showProjectNotMember(User $user, Project $project)
    {
        return Auth::check() && !$user->getBlocked() && Notification::where('idproject', $project->getId())->where('idreceiver', $user->getId())->where('notification_type', 'invite')->exists();
    }
}
