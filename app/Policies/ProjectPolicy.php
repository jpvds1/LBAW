<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Project;
use App\Models\Membership;

use Illuminate\Support\Facades\Auth;

class ProjectPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function show(User $user, Project $project){
        $membership = Membership::where('idproject', $project->getId())->where('iduser', $user->getId());
        return Auth::check() && $membership;
    }

    public function showProjectForm(User $user){
        return Auth::check();
    }

    public function createProject(User $user){
        return Auth::check() && !$user->admin;
    }

    public function showProjectTasks(User $user, Project $project){
        $membership = Membership::where('idproject', $project->getId())->where('iduser', $user->getId());
        return Auth::check() && $membership;
    }

    public function showProjectMembers(User $user, Project $project){
        $membership = Membership::where('idproject', $project->getId())->where('iduser', $user->getId());
        return Auth::check() && $membership;
    }

    public function demoteMember(User $user, Project $project){
        $coordinator = Membership::where('idproject', $project->getId())->where('iduser', $user->getId())->where('is_coordinator', true);
        return Auth::check() && $coordinator;
    }

    public function promoteMember(User $user, Project $project){
        $coordinator = Membership::where('idproject', $project->getId())->where('iduser', $user->getId())->where('is_coordinator', true);
        return Auth::check() && $coordinator;
    }

    public function removeMember(User $user, Project $project){
        $coordinator = Membership::where('idproject', $project->getId())->where('iduser', $user->getId())->where('is_coordinator', true);
        return Auth::check() && $coordinator;
    }
}
