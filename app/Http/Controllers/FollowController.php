<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Follow;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ValidationController;
class FollowController extends Controller
{
    private $notificationController;
    public function __construct()
    {
        $this->notificationController = new NotificationController();
    }
    public function showFollowers(Request $request)
    {
        $iduser = request('id');
        if(ValidationController::validateUrl($iduser)){
            return view('pages.invalidurl');
        }
        $this->authorize('showFollowers', Follow::class);

        $user = User::findOrFail(Auth::user()->getId());
        $followers = $user->followers;
        return view('pages.followers', ['followers' => $followers]);
    }

    public function showFollowing(Request $request)
    {
        $iduser = request('id');
        if(ValidationController::validateUrl($iduser)){
            return view('pages.invalidurl');
        }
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

        $this->notificationController->sendUserNotification($request->iduser, 'follow');

        return redirect()->back();
    }

    public function unfollowUser(Request $request)
    {
        $this->authorize('unfollow', Follow::class);

        $follow = Follow::where('idfollowed', $request->iduser)->where('idfollower', Auth::user()->getId())->first();
        $follow->delete();

        $this->notificationController->sendUserNotification($request->iduser, 'unfollow');

        return redirect()->back();
    }
}
