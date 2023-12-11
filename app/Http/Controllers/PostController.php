<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Project;

class PostController extends Controller
{
    public function createPost(Request $request)
    {
        $project = Project::find(request('idproject'));

        $post = new Post();
        $post->content = $request->content;
        $post->date = date('Y-m-d H:i:s');
        $post->idauthor = auth()->user()->getId();
        $post->idproject = $request->idproject;
        $post->save();

        return view('/project/{{request->idproject}}/forum', ['project' => $project]);
    }
}
