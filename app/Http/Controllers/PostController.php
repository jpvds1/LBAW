<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Project;

use Illuminate\Support\Facades\Log;

class PostController extends Controller
{
    public function createPost(Request $request)
    {
        $project = Project::find($request->idproject);
        //$this->authorize('createPost', $project);


        $this->validate($request, [
            'content' => 'required',
        ]);

        $post = new Post();
        $post->content = $request->content;
        $post->date = date('Y-m-d H:i:s');
        $post->idauthor = auth()->user()->getId();
        $post->idproject = $request->idproject;
        $post->save();

        return view('pages.projectforum', ['project' => $project]);
    }

    public function deletePost(Request $request)
    {
        log::info($request);
        $post = Post::find($request->idpost);

        //$this->authorize('deletePost', $post);

        $project = Project::find($request->idproject);
        $post->delete();

        return view('pages.projectforum', ['project' => $project]);
    }
}
