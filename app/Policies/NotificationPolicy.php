<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class NotificationPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function showUserNotifications(User $user)
    {
        return Auth::check() && !$user->getBlocked();
    }

    public function sendUserNotification(User $user)
    {
        return Auth::check() && !$user->getBlocked();
    }

    public function sendProjectNotification(User $user)
    {
        return Auth::check() && !$user->getBlocked();
    }

    public function sendUserProjectNotification(User $user)
    {
        return Auth::check() && !$user->getBlocked();
    }

    public function sendTaskNotification(User $user)
    {
        return Auth::check() && !$user->getBlocked();
    }

    public function deleteNotification(User $user)
    {
        return Auth::check() && !$user->getBlocked();
    }
}
