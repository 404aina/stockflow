<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Display login page
    public function showLogin()
    {
        return view('auth.login');
    }

    // Process login request
    public function login(Request $request)
    {
        // Check submitted information
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Check whether email and password are correct
        if (Auth::attempt($credentials)) {

            // Generate a fresh session ID
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        // Return an error if credentials are incorrect
        throw ValidationException::withMessages([
            'email' => 'The provided credentials are incorrect.',
        ]);
    }

    // Log out the user
    public function logout(Request $request)
    {
        Auth::logout();

        // End the existing session
        $request->session()->invalidate();

        // Generate a new security token
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}