<?php

namespace App\Policies;

use Illuminate\Support\Facades\Auth;

use App\Models\User;
use App\Models\DirectMessage;

class DirectMessagePolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function showDMs(User $user){
        return Auth::check() && !$user->getBlocked();
    }

    public function showMessages(User $user){
        return Auth::check() && !$user->getBlocked();
    }

    public function createMessage(User $user){
        return Auth::check() && !$user->getBlocked();
    }

    public function deleteMessage(User $user, DirectMessage $message){
        return Auth::check() && !$user->getBlocked() && $message->getSender()->getId() == $user->getId();
    }

}
