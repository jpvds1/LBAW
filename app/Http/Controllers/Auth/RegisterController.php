<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\View\View;

use App\Models\User;

class RegisterController extends Controller
{
    /**
     * Display a login form.
     */
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    /**
     * Register a new user.
     */
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:30',
            'email' => 'required|email|max:50|unique:users',
            'password' => 'required|min:8|confirmed',
            'date_of_birth' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $maxDate = now()->subYears(18)->format('Y-m-d');
                    if ($value >= $maxDate) {
                        $fail("The date of birth must be before $maxDate.");
                    }
                },
            ],
        ]);

        User::create([
            'username' => $request->username,
            'name' => '',
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'description' => '',
            'date_of_entry' => date('Y-m-d'),
            'date_of_birth' => $request->date_of_birth,
            'image' => '',
            'sex' => 'N',
            'private' => FALSE,
            'admin' => FALSE
        ]);

        $credentials = $request->only('email', 'password');
        Auth::attempt($credentials);
        $request->session()->regenerate();
        return redirect('/home')->withSuccess('You have successfully registered & logged in!');
    }
}
