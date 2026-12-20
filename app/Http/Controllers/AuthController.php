<?php

namespace App\Http\Controllers;

use App\Models\User;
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

            $request->session()->forget('stockflow_demo');

            return redirect()->intended(route('dashboard'));
        }

        // Return an error if credentials are incorrect
        throw ValidationException::withMessages([
            'email' => 'The provided credentials are incorrect.',
        ]);
    }

    public function demo(Request $request)
    {
        // The visitor cannot supply the account ID or the role.
        $id = config('demo.user_id');
        abort_unless($id > 0, 404);

        $demo = User::where('role', 'demo')->find($id);

        if (! $demo) {
            return redirect()->route('login')->withErrors([
                'demo' => 'The demo is temporarily unavailable.',
            ]);
        }

        Auth::login($demo);
        $request->session()->regenerate();
        $request->session()->put('stockflow_demo', true);
        $request->session()->forget('url.intended');

        return redirect()->route('dashboard');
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