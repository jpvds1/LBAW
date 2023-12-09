<?php

namespace App\Policies;

use App\Models\User;

use Illuminate\Support\Facades\Auth;

class UserPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function blockUser(User $user)
    {
        return $user->admin;
    }

    public function unblockUser(User $user)
    {
        return $user->admin;
    }

    public function showUserProjects(User $user)
    {
        return Auth::check();
    }

    public function showUserProfile(User $user)
    {
        return !($user->blocked) && Auth::check();
    }

    public function showUserForm(User $user)
    {
        return !($user->blocked) && Auth::check();
    }

    public function deleteProfile(User $user)
    {
        return Auth::check();
    }

    public function showAdminUsers(User $user)
    {
        return $user->getAdmin();
    }

    public function showAdminProjects(User $user)
    {
        return $user->getAdmin();
    }

    public function showAdminReports(User $user)
    {
        return $user->getAdmin();
    }
}
