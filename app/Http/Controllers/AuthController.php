<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle the login form submission.
     */
    public function login(Request $request)
    {
        // 1. Validate the submitted credentials
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // 2. Attempt authentication
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // 3. Regenerate the session to prevent session fixation
            $request->session()->regenerate();

            // 4. Redirect into the application
            return redirect()->intended(route('courses.index'))
                ->with('success', 'Welcome back, '.Auth::user()->name.'!');
        }

        // 5. Generic error: never reveal whether the email exists
        return back()
            ->withErrors(['email' => 'The provided credentials do not match our records.'])
            ->onlyInput('email');
    }

    /**
     * Show the registration form.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle the registration form submission.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // Only name, email and password are used. Any "role" sent by the
        // browser is ignored; the database default makes the user a "user".
        // The password is hashed automatically by the 'hashed' cast.
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('courses.index')
            ->with('success', "Welcome, {$user->name}! Your account has been created.");
    }

    /**
     * Log the user out (POST only).
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidate the session and regenerate the CSRF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have been logged out.');
    }
}
