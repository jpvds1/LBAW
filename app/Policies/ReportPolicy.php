<?php

namespace App\Policies;
use Illuminate\Support\Facades\Auth;

use App\Models\User;

class ReportPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function createUserReport(User $user){
        return Auth::check();
    }

    public function createProjectReport(User $user){
        return Auth::check();
    }
}
