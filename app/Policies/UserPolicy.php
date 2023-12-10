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

    public function showUserProjects(User $user)
    {
        return Auth::check();
    }

    public function showUserProfile(User $user)
    {
        return !($user->getBlocked()) && Auth::check();
    }

    public function showUserForm(User $user)
    {
        return !($user->getBlocked()) && Auth::check();
    }

    public function deleteProfile(User $user)
    {
        return Auth::check();
    }

    public function showAdminUsers(User $user)
    {
        return Auth::check() && $user->getAdmin();
    }

    public function showAdminProjects(User $user)
    {
        return Auth::check() && $user->getAdmin();
    }

    public function showAdminReports(User $user)
    {
        return Auth::check() && $user->getAdmin();
    }

    public function showAdminAppeals(User $user)
    {
        return Auth::check() && $user->getAdmin();
    }

    public function blockUser(User $user)
    {
        return Auth::check() && $user->getAdmin();
    }

    public function unblockUser(User $user)
    {
        return Auth::check() && $user->getAdmin();
    }

    public function showAppealBlockPage(User $user)
    {
        return Auth::check() && $user->getBlocked();
    }

    public function appealBlock(User $user)
    {
        return Auth::check() && $user->getBlocked();
    }

    public function deleteAppeal(User $user)
    {
        return Auth::check() && $user->getAdmin();
    }
}
