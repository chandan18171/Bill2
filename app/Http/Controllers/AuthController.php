<?php

namespace App\Http\Controllers; // Define the namespace for the controller

use App\Models\User; // Import the User model
use Illuminate\Http\Request; // Import the Request class for handling inputs
use Illuminate\Support\Facades\Auth; // Import the Auth facade for session management
use Illuminate\Support\Facades\Hash; // Import the Hash facade for password hashing

class AuthController extends Controller // Define the AuthController class
{
    /**
     * Show the login form.
     */
    public function showLogin() // Method to return the login view
    {
        return view('auth.login'); // Return the login Blade template
    }

    /**
     * Handle the login request.
     */
    public function login(Request $request) // Method to process login data
    {
        // Validate user input: email and password are required
        $credentials = $request->validate([
            'email' => 'required|email', // Email must be provided and valid
            'password' => 'required', // Password must be provided
        ]);

        // Attempt to log the user in using the provided credentials
        if (Auth::attempt($credentials)) { 
            // Get the authenticated user
            $user = Auth::user();

            // Check if the user's account is active
            if (!$user->isActive()) {
                Auth::logout(); // Log the user out immediately
                // Redirect back with a specific deactivation message
                return back()->withErrors([
                    'email' => 'Your account has been deactivated. Contact admin.',
                ]);
            }

            $request->session()->regenerate(); // Regenerate session to prevent fixation attacks

            // Check if the user is an admin and redirect accordingly
            if ($user->isAdmin()) {
                return redirect('/admin/dashboard'); // Redirect admin to admin dashboard
            }

            // Default redirect for regular users
            return redirect()->intended('dashboard'); // Redirect to previous page or dashboard
        }

        // If login fails, redirect back with an error message
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * Show the registration form.
     */
    public function showRegister() // Method to return the register view
    {
        return view('auth.register'); // Return the register Blade template
    }

    /**
     * Handle the registration request.
     */
    public function register(Request $request) // Method to process registration data
    {
        // Validate input: name, email (unique), and password (confirmed)
        $request->validate([
            'name' => 'required|string|max:255', // Name is required
            'email' => 'required|string|email|max:255|unique:users', // Email must be unique in users table
            'password' => 'required|string|min:6|confirmed', // Password must be at least 6 characters and confirmed
        ]);

        // Create the new user in the database
        User::create([
            'name' => $request->name, // Save name
            'email' => $request->email, // Save email
            'password' => Hash::make($request->password), // Hash the password before saving
        ]);

        // Redirect to the login page after successful registration
        return redirect()->route('login')->with('success', 'Registration successful! Please login.');
    }

    /**
     * Handle the logout request.
     */
    public function logout(Request $request) // Method to log the user out
    {
        Auth::logout(); // Log the user out from the session
        $request->session()->invalidate(); // Invalidate the existing session
        $request->session()->regenerateToken(); // Regenerate the CSRF token

        return redirect('/login'); // Redirect back to the login page
    }
}
