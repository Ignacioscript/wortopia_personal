<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(): View
    {
        // @desc Show login
        // @route GET /login
        return view('auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        //Retrieve and validate inputs
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string'
        ]);

        //Attemp to authenticate the user
       if(Auth::attempt($credentials)) {
           //Regenerate the session to prevent fixation attack
           $request->session()->regenerate();

           return redirect()->intended(route('home'))->with('success', 'You are now logged in!');
       }

       //If auth fails, redirect with error
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records'
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
       // return redirect('/');

    }
}
