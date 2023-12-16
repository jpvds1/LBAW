<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Follow;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
class FollowController extends Controller
{
    public function showFollowers(Request $request)
    {
        $this->authorize('showFollowers', Follow::class);

        $user = User::findOrFail(Auth::user()->getId());
        $followers = $user->followers;
        return view('pages.followers', ['followers' => $followers]);
    }

    public function showFollowing(Request $request)
    {
        $this->authorize('showFollowing', Follow::class);

        $user = User::findOrFail(Auth::user()->getId());
        $followings = $user->following;
        return view('pages.following', ['followings' => $followings]);
    }

    public function followUser(Request $request)
    {
        $this->authorize('follow', Follow::class);

        $follow = new Follow();
        $follow->idfollowed = $request->iduser;
        $follow->idfollower = Auth::user()->getId();
        $follow->save();

        $notification = new Notification();
        $notification->date = date('Y-m-d H:i:s');
        $notification->notification_type = 'follow';
        $notification->idsender = Auth::user()->getId();
        $notification->idreceiver = $request->iduser;
        $notification->save();

        return redirect()->back();
    }

    public function unfollowUser(Request $request)
    {
        $this->authorize('unfollow', Follow::class);

        $follow = Follow::where('idfollowed', $request->iduser)->where('idfollower', Auth::user()->getId())->first();
        $follow->delete();

        $notification = new Notification();
        $notification->date = date('Y-m-d H:i:s');
        $notification->notification_type = 'unfollow';
        $notification->idsender = Auth::user()->getId();
        $notification->idreceiver = $request->iduser;
        $notification->save();

        return redirect()->back();
    }
}
