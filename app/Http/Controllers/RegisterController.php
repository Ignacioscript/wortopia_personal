<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RegisterController extends Controller
{
    public function register(): View
    {
        // @desc Show register
        // @route GET /register
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        //Retrieve inputs and validate them
        $validateData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:100|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        //Hash the password
        $validateData['password'] = Hash::make($validateData['password']);

        //create new user
        $user = User::create($validateData);

        return redirect()->route("login")->with('success', 'You are registered and can log in!');
    }
}
