<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FollowPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function follow(User $user)
    {
        return Auth::check() && !Auth::user()->getBlocked() && !Auth::user()->getAdmin();
    }

    public function unfollow(User $user)
    {
        return Auth::check() && !Auth::user()->getBlocked() && !Auth::user()->getAdmin();
    }

    public function showFollowers(User $user)
    {
        return Auth::check() && !Auth::user()->getBlocked();
    }

    public function showFollowing(User $user)
    {
        return Auth::check() && !Auth::user()->getBlocked();
    }
}
