<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class OAuthController extends Controller
{
    public function redirectGoogle() {
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle() {

        // Creates user via google authentication
        $google_user = Socialite::driver('google')->stateless()->user();
        if(User::where('idgoogle', $google_user->getId())->exists()){
            $user = User::where('idgoogle', $google_user->getId())->first();
            Auth::login($user);
            return redirect()->intended('home');
        }
        // Otherwise, simply log in with the existing user
        else {
            return view('auth.defineusername', ['name' => $google_user->getName(),'email' => $google_user->getEmail(),'idGoogle' => $google_user->getId(), 'idGithub' => null]);
        }
    }

    public function redirectGithub() {
        return Socialite::driver('github')->redirect();
    }

    public function callbackGithub() {
        // Creates user via github authentication
        $github_user = Socialite::driver('github')->stateless()->user();
        if(User::where('idgithub', $github_user->getId())->exists()){
            $user = User::where('idgithub', $github_user->getId())->first();
            Auth::login($user);
            return redirect()->intended('home');
        }
        // Otherwise, simply log in with the existing user
        else {
            $idgoogle = null;
            return view('auth.defineusername', ['name' => $github_user->getName(),'email' => $github_user->getEmail(),'idGithub' => $github_user->getId(), 'idGoogle' => null]);
        }
    }

    public function oAuthRegister(Request $request){
        $request->validate(['username'=>'required|string', 'date_of_birth' => ['required', 'date',
            function ($attribute, $value, $fail) {
                $maxDate = now()->subYears(18)->format('Y-m-d');
                if ($value >= $maxDate) {
                    $fail("The date of birth must be before $maxDate.");
                }
            },
        ],]);
        $user = new User();
        $user->username=$request->username;
        $user->name=$request->name;
        $user->email=$request->email;
        $user->date_of_entry=date('Y-m-d');
        $user->date_of_birth=$request->date_of_birth;
        if($request->idGoogle){
            $user->idgoogle=$request->idGoogle;
        }
        else{
            $user->idgithub=$request->idGithub;
        }
        $user->save();
        Auth::login($user);
        return redirect('/');
    }
}
