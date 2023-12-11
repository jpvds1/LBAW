<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use App\Models\Project;
use App\Models\Membership;
use App\Models\Assigned;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;

class TaskPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function showTask(User $user, Task $task)
    {
        $membership = Membership::where('idproject', $task->idproject)->where('iduser', Auth::user()->getId());
        return Auth::check() && $membership && !$user->getBlocked();
    }

    public function showTaskForm(User $user)
    {
        return Auth::check() && !$user->getBlocked();
    }

    public function createComment(User $user, Task $task)
    {
        $membership = Membership::where('idproject', $task->idproject)->where('iduser', Auth::user()->getId());
        return Auth::check() && $membership && !$user->getBlocked();
    }

    public function createTask(User $user, string $idproject)
    {
        $membership = Membership::where('idproject', $idproject)->where('iduser', Auth::user()->getId());
        return Auth::check() && $membership && !$user->getBlocked();
    }

    public function showTaskEditForm(User $user, Task $task)
    {
        $membership = Membership::where('idproject', $task->idproject)->where('iduser', Auth::user()->getId());
        return Auth::check() && $membership && !$user->getBlocked();
    }

    public function editTask(User $user, Task $task)
    {
        $coordinator = Membership::where('idproject', $task->idproject)->where('iduser', Auth::user()->getId())->where('is_coordinator', true);
        $author = Task::where('idauthor', $user->getId())->where('idproject', $task->idproject);
        $assigned = Assigned::where('idtask', $task->getId())->where('iduser', $user->getId());

        return Auth::check() && ($coordinator || $author || $assigned) && !$user->getBlocked();
    }

    public function assignMember(User $user, Task $task)
    {
        $coordinator = Membership::where('idproject', $task->idproject)->where('iduser', Auth::user()->getId())->where('is_coordinator', true);
        $author = Task::where('idauthor', $user->getId())->where('idproject', $task->idproject);
        $assigned = Assigned::where('idtask', $task->getId())->where('iduser', $user->getId());

        return Auth::check() && ($coordinator || $author || $assigned) && !$user->getBlocked();
    }

    public function unassignMember(User $user, Task $task)
    {
        $coordinator = Membership::where('idproject', $task->idproject)->where('iduser', Auth::user()->getId())->where('is_coordinator', true);
        $author = Task::where('idauthor', $user->getId())->where('idproject', $task->idproject);
        $assigned = Assigned::where('idtask', $task->getId())->where('iduser', $user->getId());

        return Auth::check() && ($coordinator || $author || $assigned) && !$user->getBlocked();
    }

    public function completeTask(User $user, Task $task)
    {
        return Auth::check() && !$user->getBlocked() && ($task->isUserAssigned($user->getId()) || $user->isCoordinator($task->idproject));
    }

    public function uncompleteTask(User $user, Task $task)
    {
        return Auth::check() && !$user->getBlocked() && ($task->isUserAssigned($user->getId()) || $user->isCoordinator($task->idproject));
    }
}
