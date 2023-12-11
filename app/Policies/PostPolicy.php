<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Post;
use App\Models\Project;

use Illuminate\Support\Facades\Log;


class PostPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function createPost(User $user, Project $project): bool
    {
        log::info("a");
        return $user->belongsToProject($project) && !$user->isBlocked();
    }

    public function deletePost(User $user, Post $post): bool
    {
        $project = Project::findOrFail($post->getIdProject());
        return $user->belongsToProject($project) && !$user->isBlocked() && $post->idauthor == $user->getId();
    }
}
